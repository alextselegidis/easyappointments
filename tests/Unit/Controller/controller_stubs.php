<?php

// Framework stand-ins for running single controller actions. Every call on a model or library is recorded.

class EA_Controller
{
    public ArrayObject $calls;

    public function __get(string $name): object
    {
        return new class ($name, $this->calls) {
            public function __construct(private string $name, private ArrayObject $calls) {}

            public function __call(string $method, array $arguments): mixed
            {
                $this->calls[] = [$this->name . '.' . $method, $arguments];

                $record = [
                    'id' => 1,
                    'hash' => 'hash',
                    'id_users_provider' => 2,
                    'id_users_customer' => 1,
                    'id_services' => 1,
                    'services' => [1],
                    'is_private' => false,
                    'start_datetime' => '2030-01-07 10:00:00',
                    'end_datetime' => '2030-01-07 10:30:00',
                    'duration' => 30,
                    'color' => '',
                    'timezone' => 'UTC',
                ];

                if ($method === 'query') {
                    return new class {
                        public function row_array(): array
                        {
                            return ['acquired' => '1'];
                        }
                    };
                }

                return match ($method) {
                    'get' => [$record],
                    'find' => $record,
                    'save' => 1,
                    'get_available_hours' => ['10:00'],
                    'calculate_end_datetime' => $record['end_datetime'],
                    'ip_address' => '127.0.0.1',
                    'exists' => false,
                    default => null,
                };
            }
        };
    }
}

const ANY_PROVIDER = 'any-provider';
const DEFAULT_COMPANY_COLOR = '#ffffff';
const WEBHOOK_APPOINTMENT_SAVE = 'appointment_save';
const WEBHOOK_CUSTOMER_SAVE = 'customer_save';

function request(?string $key = null, mixed $default = null): mixed
{
    $request = $GLOBALS['ea_test_request'];

    return $key === null ? $request : $request[$key] ?? $default;
}

function method(string $method): void {}

function check(string $key, string $type): void {}

function json_response(array $content = []): void {}

function json_exception(Throwable $e): void
{
    throw $e;
}

function response(string $content = '', int $status = 200): void {}

function allow_iframe_embedding(): void {}

function lang(string $line): string
{
    return $line;
}

function config(array|string|null $key = null): mixed
{
    return null;
}
