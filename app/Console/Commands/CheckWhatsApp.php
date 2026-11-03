<?php

namespace App\Console\Commands;

use App\Support\WhatsApp;
use Illuminate\Console\Command;

class CheckWhatsApp extends Command
{
    protected $signature = 'whatsapp:check';

    protected $description = 'Show the store WhatsApp number that the website uses, and a test link';

    public function handle(): int
    {
        if (! WhatsApp::isConfigured()) {
            $this->error('The store WhatsApp number is not set (or is too short).');
            $this->line('Add it to your .env file, for example:  STORE_WHATSAPP=923001234567');
            $this->line('Then run:  php artisan config:clear');

            return self::FAILURE;
        }

        $this->info('Store WhatsApp number: +' . WhatsApp::number());
        $this->line('Test link: ' . WhatsApp::url('Test message from the Khan Super Store website'));

        $this->newLine();
        $this->line('How customer phone numbers are turned into WhatsApp numbers:');

        foreach (['0300 1234567', '0300-1234567', '+92 300 1234567', '00923001234567', '12345'] as $phone) {
            $this->line(sprintf('  %-18s => %s', $phone, WhatsApp::normalizePhone($phone) ?? '(not a valid number)'));
        }

        return self::SUCCESS;
    }
}