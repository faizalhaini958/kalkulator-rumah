<?php

namespace Tests\Unit;

use App\Models\Contractor;
use PHPUnit\Framework\TestCase;

class WhatsAppIntegrationTest extends TestCase
{
    public function test_whatsapp_url_without_message(): void
    {
        $contractor = new Contractor();
        $contractor->phone = '0131234567';
        $contractor->whatsapp = '0191234567';

        $url = $contractor->whatsappUrl();

        $this->assertSame('https://wa.me/6191234567', $url);
    }

    public function test_whatsapp_url_with_message(): void
    {
        $contractor = new Contractor();
        $contractor->phone = '0131234567';
        $contractor->whatsapp = '0191234567';

        $url = $contractor->whatsappUrl('Hello World');

        $this->assertStringContainsString('https://wa.me/6191234567?text=', $url);
        $this->assertStringContainsString('Hello', $url);
    }

    public function test_whatsapp_url_falls_back_to_phone(): void
    {
        $contractor = new Contractor();
        $contractor->phone = '0131234567';
        $contractor->whatsapp = null;

        $url = $contractor->whatsappUrl();

        $this->assertSame('https://wa.me/6131234567', $url);
    }

    public function test_whatsapp_url_encodes_special_characters(): void
    {
        $contractor = new Contractor();
        $contractor->phone = '0131234567';

        $url = $contractor->whatsappUrl('Saya & anda');

        $this->assertStringContainsString(urlencode('Saya & anda'), $url);
    }

    public function test_formatted_phone_10_digits(): void
    {
        $contractor = new Contractor();
        $contractor->phone = '0131234567';

        $this->assertSame('013-123 4567', $contractor->formattedPhone());
    }

    public function test_formatted_phone_11_digits(): void
    {
        $contractor = new Contractor();
        $contractor->phone = '01112345678';

        $this->assertSame('011-1234 5678', $contractor->formattedPhone());
    }
}
