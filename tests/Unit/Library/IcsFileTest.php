<?php

namespace Tests\Unit\Library;

use Ics_file;
use ReflectionClass;
use Tests\TestCase;

class IcsFileTest extends TestCase
{
    private function stream(string $method): string
    {
        require_once APPPATH . 'libraries/Ics_file.php';

        if (!function_exists('lang')) {
            eval('function lang(string $line, string $for = "", array $attributes = []): string { return $line; }');
        }

        // The constructor only fetches the CodeIgniter instance, which the stream generation does not need.
        $ics_file = (new ReflectionClass(Ics_file::class))->newInstanceWithoutConstructor();

        $provider = [
            'first_name' => 'Pat',
            'last_name' => 'Provider',
            'email' => 'provider@example.org',
            'phone_number' => '1',
            'address' => 'A',
            'city' => 'C',
            'zip_code' => 'Z',
            'timezone' => 'Europe/Amsterdam',
        ];

        $customer = [
            'first_name' => 'Cora',
            'last_name' => 'Customer',
            'email' => 'customer@example.org',
            'phone_number' => '2',
            'address' => 'A',
            'city' => 'C',
            'zip_code' => 'Z',
        ];

        $appointment = [
            'id' => 7,
            'id_caldav_calendar' => null,
            'start_datetime' => '2026-12-15 10:00:00',
            'end_datetime' => '2026-12-15 11:00:00',
            'update_datetime' => '2026-12-14 09:00:00',
            'notes' => '',
            'meeting_link' => null,
        ];

        return $ics_file->get_stream(
            $appointment,
            ['name' => 'Checkup', 'location' => ''],
            $provider,
            $customer,
            $method,
        );
    }

    public function testProviderStreamIsPublishWithoutRsvp()
    {
        $ics = $this->stream('PUBLISH');

        $this->assertStringContainsString('METHOD:PUBLISH', $ics);
        $this->assertStringNotContainsString('METHOD:REQUEST', $ics);
        $this->assertStringNotContainsString('RSVP=TRUE', $ics);
    }

    public function testCustomerStreamIsRequestWithOrganizerAndRsvp()
    {
        $ics = $this->stream('REQUEST');

        $this->assertStringContainsString('METHOD:REQUEST', $ics);
        $this->assertMatchesRegularExpression('/ORGANIZER[^\r\n]*provider@example\.org/', $ics);
        $this->assertMatchesRegularExpression('/ATTENDEE[^:]*RSVP=TRUE[^:]*:mailto:customer@example\.org/s', $ics);
    }

    public function testNoIncorrectVtimezoneIsEmitted()
    {
        foreach (['REQUEST', 'PUBLISH'] as $method) {
            $ics = $this->stream($method);

            $this->assertStringNotContainsString('BEGIN:VTIMEZONE', $ics);
            $this->assertStringNotContainsString('BYDAY=1SU', $ics);
            $this->assertMatchesRegularExpression('/DTSTART:\d{8}T\d{6}Z/', $ics);
        }
    }
}
