<?php

namespace Tests\Unit;

use App\Services\ImageStorage;
use App\Support\WhatsApp;
use PHPUnit\Framework\TestCase;

class HelpersTest extends TestCase
{
    public function test_customer_phone_numbers_become_whatsapp_numbers(): void
    {
        $this->assertSame('923001234567', WhatsApp::normalizePhone('0300 1234567'));
        $this->assertSame('923001234567', WhatsApp::normalizePhone('0300-1234567'));
        $this->assertSame('923001234567', WhatsApp::normalizePhone('+92 300 1234567'));
        $this->assertSame('923001234567', WhatsApp::normalizePhone('00923001234567'));
        $this->assertNull(WhatsApp::normalizePhone('12345'));
        $this->assertNull(WhatsApp::normalizePhone(null));
    }

    public function test_thumbnail_path_is_next_to_the_image(): void
    {
        $this->assertSame('products/thumbs/abc.webp', ImageStorage::thumbPath('products/abc.webp'));
        $this->assertSame('categories/thumbs/x.jpg', ImageStorage::thumbPath('categories/x.jpg'));
    }
}