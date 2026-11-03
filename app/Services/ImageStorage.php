<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * One place for saving and removing uploaded images.
 *
 * Every upload is checked, turned upright (phone photos), shrunk to a sensible
 * size, compressed and saved as WebP, together with a small thumbnail:
 *   storage/app/public/products/<name>.webp
 *   storage/app/public/products/thumbs/<name>.webp
 *
 * Needs the PHP GD extension. Without GD the original file is saved untouched.
 */
class ImageStorage
{
    public const DISK = 'public';
    public const QUALITY = 82;

    /** folder => [main max width, main max height, thumb max width, thumb max height] */
    private const PRESETS = [
        'products' => [1000, 1000, 400, 400],
        'categories' => [1400, 1050, 600, 450],
    ];

    /** products/abc.webp  ->  products/thumbs/abc.webp */
    public static function thumbPath(string $path): string
    {
        $dir = dirname($path);

        return ($dir === '.' ? '' : $dir . '/') . 'thumbs/' . basename($path);
    }

    /**
     * Saves an uploaded image and returns the stored path of the main image.
     * Problems are reported as a normal validation error on $field.
     */
    public function store(UploadedFile $file, string $folder, string $field = 'image'): string
    {
        if (! $this->canProcess()) {
            return $file->store($folder, self::DISK);
        }

        [$mainW, $mainH, $thumbW, $thumbH] = self::PRESETS[$folder] ?? [1000, 1000, 400, 400];

        [$source, $type] = $this->load($file, $field);

        $format = function_exists('imagewebp') ? 'webp' : ($type === IMAGETYPE_PNG ? 'png' : 'jpg');
        $path = $folder . '/' . Str::random(40) . '.' . $format;

        $disk = Storage::disk(self::DISK);
        $disk->put($path, $this->encode($this->resize($source, $mainW, $mainH, $format), $format));
        $disk->put(self::thumbPath($path), $this->encode($this->resize($source, $thumbW, $thumbH, $format), $format));

        return $path;
    }

    /**
     * Deletes a stored image and its thumbnail. Demo images (full URLs) and
     * images that live in /public/images are never touched.
     */
    public function delete(?string $path): void
    {
        if (blank($path) || Str::startsWith($path, ['http://', 'https://', 'images/'])) {
            return;
        }

        Storage::disk(self::DISK)->delete([$path, self::thumbPath($path)]);
    }

    /* ---------------- Processing ---------------- */

    private function canProcess(): bool
    {
        return extension_loaded('gd') && function_exists('imagecreatetruecolor');
    }

    /** @return array{0: GdImage, 1: int} the decoded image and its original type */
    private function load(UploadedFile $file, string $field): array
    {
        $path = $file->getRealPath();
        $info = $path ? @getimagesize($path) : false;

        if ($info === false) {
            $this->fail($field, 'This file is not a valid image.');
        }

        [$width, $height, $type] = $info;

        if ($width < 1 || $height < 1) {
            $this->fail($field, 'This file is not a valid image.');
        }

        if (! $this->memoryFits($width, $height)) {
            $this->fail($field, "This image is too large to process ({$width} x {$height} px). Please make it smaller (about 4000 px or less on the longest side) and try again.");
        }

        $image = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            default => false,
        };

        if (! $image) {
            $this->fail($field, 'This image could not be processed. Please try a different file.');
        }

        if ($type === IMAGETYPE_JPEG) {
            $image = $this->fixOrientation($image, $path);
        }

        imagepalettetotruecolor($image);

        return [$image, $type];
    }

    /** Shrinks the image to fit inside the box. It is never made bigger. */
    private function resize(GdImage $source, int $maxWidth, int $maxHeight, string $format): GdImage
    {
        $width = imagesx($source);
        $height = imagesy($source);

        $scale = min($maxWidth / $width, $maxHeight / $height, 1);
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        $target = imagecreatetruecolor($newWidth, $newHeight);

        if ($format === 'jpg') {
            // JPG has no transparency: transparent areas become white
            imagefill($target, 0, 0, imagecolorallocate($target, 255, 255, 255));
        } else {
            imagealphablending($target, false);
            imagesavealpha($target, true);
            imagefilledrectangle($target, 0, 0, $newWidth, $newHeight, imagecolorallocatealpha($target, 0, 0, 0, 127));
        }

        imagecopyresampled($target, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        return $target;
    }

    private function encode(GdImage $image, string $format): string
    {
        ob_start();

        match ($format) {
            'webp' => imagewebp($image, null, self::QUALITY),
            'png' => imagepng($image, null, 6),
            default => imagejpeg($image, null, 85),
        };

        return (string) ob_get_clean();
    }

    /** Phone photos carry a "rotate me" flag (EXIF). This turns the picture upright. */
    private function fixOrientation(GdImage $image, string $path): GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($path);
        $angle = match ((int) ($exif['Orientation'] ?? 1)) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($angle === 0) {
            return $image;
        }

        return imagerotate($image, $angle, 0) ?: $image;
    }

    /** A huge picture can run PHP out of memory (a crash nobody can catch), so check first. */
    private function memoryFits(int $width, int $height): bool
    {
        $limit = $this->memoryLimit();

        if ($limit <= 0) {
            return true; // no limit
        }

        $needed = (int) ($width * $height * 4 * 2.2);   // decoded picture plus working copies

        return memory_get_usage(true) + $needed < $limit * 0.9;
    }

    private function memoryLimit(): int
    {
        $value = trim((string) ini_get('memory_limit'));

        if ($value === '' || $value === '-1') {
            return -1;
        }

        $number = (int) $value;

        return match (strtolower(substr($value, -1))) {
            'g' => $number * 1024 ** 3,
            'm' => $number * 1024 ** 2,
            'k' => $number * 1024,
            default => $number,
        };
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}