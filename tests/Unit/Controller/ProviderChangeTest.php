<?php

namespace Tests\Unit\Controller;

use Appointments_api_v1;
use Booking;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use ReflectionClass;
use Tests\TestCase;

/**
 * Moving an appointment to another provider must remove the events of the previous one before the record changes,
 * otherwise the new provider gets no event and the next synchronization deletes the appointment.
 *
 * The controllers run in separate processes, as they need global stand-ins for the framework.
 */
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
class ProviderChangeTest extends TestCase
{
    public function testBookingPageReschedule(): void
    {
        $this->load_stubs('controllers/Booking.php');

        $_COOKIE['csrf_cookie'] = 'token';
        $GLOBALS['ea_test_request'] = [
            'csrf_token' => 'token',
            'post_data' => [
                'manage_mode' => true,
                'appointment_hash' => 'hash',
                'appointment' => [
                    'id' => 1,
                    'id_users_provider' => 3,
                    'id_services' => 1,
                    'start_datetime' => '2030-01-07 10:00:00',
                    'end_datetime' => '2030-01-07 10:30:00',
                ],
                'customer' => ['email' => 'pat@example.org'],
            ],
        ];

        $calls = $this->run_controller(Booking::class, 'register', []);

        $this->assert_events_removed_before_save($calls, [1, 3]);
    }

    public function testApiUpdate(): void
    {
        $this->load_stubs('controllers/api/v1/Appointments_api_v1.php');

        // The event ID stands for what decoding copies over from the stored record (provider 2).
        $GLOBALS['ea_test_request'] = [
            'id_users_provider' => 3,
            'id_services' => 1,
            'id_users_customer' => 1,
            'id_google_calendar' => 'previous-event',
        ];

        $calls = $this->run_controller(Appointments_api_v1::class, 'update', [1]);

        $this->assert_events_removed_before_save($calls, [1, 3]);

        $saved = $calls[array_search('appointments_model.save', array_column($calls, 0), true)][1][0];

        $this->assertArrayNotHasKey('id_google_calendar', $saved);
    }

    private function load_stubs(string $controller): void
    {
        require_once __DIR__ . '/controller_stubs.php';
        require_once APPPATH . $controller;
    }

    private function run_controller(string $class, string $method, array $arguments): array
    {
        $calls = new \ArrayObject();

        $controller = (new ReflectionClass($class))->newInstanceWithoutConstructor();
        $controller->calls = $calls;

        $controller->$method(...$arguments);

        return $calls->getArrayCopy();
    }

    private function assert_events_removed_before_save(array $calls, array $expected_arguments): void
    {
        $names = array_column($calls, 0);

        $removal = array_search('synchronization.remove_appointment_on_provider_change', $names, true);
        $save = array_search('appointments_model.save', $names, true);

        $this->assertNotFalse($removal, 'The events of the previous provider were not removed.');
        $this->assertLessThan($save, $removal);
        $this->assertSame($expected_arguments, $calls[$removal][1]);
    }
}
