<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendTestMail extends Command
{
    protected $signature = 'mail:test {email : The address that should receive the test email}';

    protected $description = 'Send a test email using the mail settings from your .env file';

    public function handle(): int
    {
        $email = trim((string) $this->argument('email'));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Please give a valid email address.');

            return self::FAILURE;
        }

        $mailer = (string) config('mail.default');
        $smtp = (array) config('mail.mailers.smtp', []);

        $this->line('Mailer ........ ' . $mailer);

        if ($mailer === 'smtp') {
            $this->line('Host .......... ' . ($smtp['host'] ?? '-') . ':' . ($smtp['port'] ?? '-'));
            $this->line('Username ...... ' . (filled($smtp['username'] ?? null) ? substr($smtp['username'], 0, 2) . '***' : '(NOT set)'));
            $this->line('Password ...... ' . (filled($smtp['password'] ?? null) ? '(set)' : '(NOT set)'));
        }

        $this->line('From .......... ' . config('mail.from.name') . ' <' . config('mail.from.address') . '>');
        $this->newLine();

        try {
            Mail::raw(
                "This is a test email from the Khan Super Store website.\n\nIf you can read this, your email settings are working.",
                fn ($message) => $message->to($email)->subject('Test email | Khan Super Store')
            );
        } catch (Throwable $e) {
            $this->error('Sending failed: ' . $e->getMessage());
            $this->line('Check MAIL_HOST, MAIL_PORT, MAIL_USERNAME and MAIL_PASSWORD in your .env file,');
            $this->line('then run:  php artisan config:clear');

            return self::FAILURE;
        }

        if (in_array($mailer, ['log', 'array'], true)) {
            $this->warn("MAIL_MAILER is '{$mailer}': nothing was sent to a real inbox. The email was written to storage/logs/laravel.log.");
        } else {
            $this->info("Test email sent to {$email}. Please check the inbox (and the spam folder).");
        }

        return self::SUCCESS;
    }
}