<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\ImageStorage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CleanupImages extends Command
{
    protected $signature = 'images:cleanup {--delete : Really delete the unused files (without this it only lists them)}';

    protected $description = 'Find (and optionally delete) uploaded images that no product or category uses any more';

    public function handle(): int
    {
        // Every path the database still uses, plus its thumbnail
        $used = collect()
            ->merge(Product::whereNotNull('image')->pluck('image'))
            ->merge(ProductImage::pluck('path'))
            ->merge(Category::whereNotNull('image')->pluck('image'))
            ->flatMap(fn (string $path) => [$path, ImageStorage::thumbPath($path)])
            ->flip();

        $disk = Storage::disk(ImageStorage::DISK);
        $unused = [];

        foreach (['products', 'categories'] as $folder) {
            foreach ($disk->allFiles($folder) as $file) {
                if (str_starts_with(basename($file), '.')) {
                    continue;
                }

                if (! isset($used[$file])) {
                    $unused[] = $file;
                }
            }
        }

        if ($unused === []) {
            $this->info('No unused images. Storage is clean.');

            return self::SUCCESS;
        }

        $bytes = 0;
        foreach ($unused as $file) {
            $size = $disk->size($file);
            $bytes += $size;
            $this->line(sprintf('  %s  (%s KB)', $file, number_format($size / 1024, 1)));
        }

        $this->newLine();
        $this->warn(count($unused) . ' unused file(s), ' . number_format($bytes / 1024, 1) . ' KB in total.');

        if (! $this->option('delete')) {
            $this->line('Nothing was deleted. Run again with --delete to remove them.');

            return self::SUCCESS;
        }

        $disk->delete($unused);
        $this->info('Deleted.');

        return self::SUCCESS;
    }
}