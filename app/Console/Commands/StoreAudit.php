<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Throwable;

class StoreAudit extends Command
{
    protected $signature = 'store:audit';

    protected $description = 'Check the security, performance and SEO settings of the store';

    private int $fails = 0;
    private int $warns = 0;

    public function handle(): int
    {
        $production = app()->environment('production');

        $this->line('Environment: <options=bold>' . app()->environment() . '</>' . ($production ? '' : '  (some checks only matter on the live site)'));

        /* ---------------- Security ---------------- */
        $this->section('Security');

        $this->check(filled(config('app.key')), 'APP_KEY is set', 'APP_KEY is empty. Run: php artisan key:generate', 'fail');

        if ($production) {
            $this->check(! config('app.debug'), 'APP_DEBUG is off', 'APP_DEBUG is ON in production: visitors could see passwords and code. Set APP_DEBUG=false', 'fail');
            $this->check(str_starts_with((string) config('app.url'), 'https://'), 'APP_URL uses https', 'APP_URL is not https. Use your https:// address', 'warn');
            $this->check((bool) config('session.secure'), 'Session cookie is https-only', 'Set SESSION_SECURE_COOKIE=true in .env', 'warn');
            $this->check(blank(config('store.admin.password')), 'ADMIN_PASSWORD is not left in .env', 'Remove ADMIN_PASSWORD from .env now that the admin account exists', 'warn');
            $this->check(! in_array(config('mail.default'), ['log', 'array'], true), 'Mail sends real emails', "MAIL_MAILER is '" . config('mail.default') . "': customers get no emails", 'warn');
            $this->check(! filter_var(ini_get('expose_php'), FILTER_VALIDATE_BOOLEAN), 'PHP version is not advertised', 'Set expose_php = Off in php.ini', 'warn');
        } else {
            $this->ok('Debug mode is allowed while developing');
        }

        $this->check((bool) config('session.http_only'), 'Session cookie is HttpOnly', 'Set SESSION_HTTP_ONLY=true', 'fail');
        $this->check(in_array(config('session.same_site'), ['lax', 'strict'], true), 'Session cookie SameSite is ' . config('session.same_site'), 'Set SESSION_SAME_SITE=lax', 'warn');
        $this->check((bool) config('security.headers'), 'Security headers are on', 'SECURITY_HEADERS is off', 'warn');
        $this->check(config('security.csp') === 'enforce', 'Content-Security-Policy is enforced', 'Content-Security-Policy mode is "' . config('security.csp') . '"', 'warn');
        $this->check(User::where('role', User::ROLE_ADMIN)->exists(), 'At least one admin account exists', 'No admin account. Run: php artisan admin:create you@example.com', 'fail');

        /* ---------------- Performance ---------------- */
        $this->section('Performance');

        try {
            DB::connection()->getPdo();
            $this->ok('Database connection works');
        } catch (Throwable $e) {
            $this->bad('Database connection failed: ' . $e->getMessage(), 'fail');
        }

        $this->check(extension_loaded('gd'), 'GD (image processing) is installed', 'GD is missing: uploaded images will not be resized', 'warn');
        $this->check(function_exists('imagewebp'), 'WebP images are supported', 'WebP is not supported: images are saved as JPG/PNG', 'warn');
        $this->check(is_link(public_path('storage')) || is_dir(public_path('storage')), 'Storage link exists (uploaded images can be shown)', 'Run: php artisan storage:link', 'fail');

        if ($production) {
            $this->check(app()->configurationIsCached(), 'Config is cached', 'Run: php artisan optimize', 'warn');
            $this->check(app()->routesAreCached(), 'Routes are cached', 'Run: php artisan optimize', 'warn');
            $this->check(app()->eventsAreCached(), 'Events are cached', 'Run: php artisan optimize', 'warn');
            $this->check((bool) ini_get('opcache.enable'), 'OPcache is on', 'Enable opcache in php.ini', 'warn');
            $this->check(config('cache.default') !== 'database', 'Cache driver is ' . config('cache.default'), 'CACHE_STORE=database is slow: use file or redis', 'warn');
        } else {
            $this->ok('Caching of config/routes is best done only on the live site (php artisan optimize)');
        }

        /* ---------------- SEO ---------------- */
        $this->section('SEO and content');

        $this->check(Route::has('sitemap') && Route::has('robots'), 'sitemap.xml and robots.txt are ready', 'sitemap or robots route is missing', 'fail');
        $this->check(! file_exists(public_path('robots.txt')), 'No static robots.txt hides the dynamic one', 'Delete public/robots.txt', 'warn');

        $placeholders = collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($route) => ($route->defaults['view'] ?? null) === 'placeholder')
            ->map(fn ($route) => $route->getName())
            ->filter()
            ->values()
            ->all();

        $this->check($placeholders === [], 'No "Coming soon" pages are left', 'Still "Coming soon": ' . implode(', ', $placeholders), 'warn');

        $noImage = Product::active()->whereNull('image')->count();
        $noText = Product::active()->where(fn ($q) => $q->whereNull('description')->orWhere('description', ''))->count();
        $this->check($noImage === 0, 'Every product has an image', "{$noImage} active products have no image (a designed tile is shown instead)", 'warn');
        $this->check($noText === 0, 'Every product has a description', "{$noText} active products have no description (bad for search engines)", 'warn');

        $this->check(! str_contains((string) config('store.phone'), 'X'), 'Store phone number is set', 'STORE_PHONE in .env is still the placeholder', 'warn');
        $this->check(\App\Support\WhatsApp::isConfigured(), 'Store WhatsApp number is set', 'STORE_WHATSAPP in .env is missing or too short', 'warn');

        /* ---------------- Summary ---------------- */
        $this->newLine();

        if ($this->fails > 0) {
            $this->error("{$this->fails} problem(s) to fix, {$this->warns} warning(s).");

            return self::FAILURE;
        }

        $this->info($this->warns > 0 ? "No problems. {$this->warns} warning(s) to look at." : 'Everything looks good.');

        return self::SUCCESS;
    }

    private function section(string $title): void
    {
        $this->newLine();
        $this->line("<options=bold>{$title}</>");
    }

    private function check(bool $passed, string $okText, string $badText, string $level = 'warn'): void
    {
        $passed ? $this->ok($okText) : $this->bad($badText, $level);
    }

    private function ok(string $text): void
    {
        $this->line("  <fg=green>OK  </> {$text}");
    }

    private function bad(string $text, string $level): void
    {
        if ($level === 'fail') {
            $this->fails++;
            $this->line("  <fg=red>FAIL</> {$text}");
        } else {
            $this->warns++;
            $this->line("  <fg=yellow>WARN</> {$text}");
        }
    }
}