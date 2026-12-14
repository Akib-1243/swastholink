<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Shared\Security\SensitiveDataRedactor;
use Illuminate\Support\Str;
use Monolog\Level;
use Monolog\LogRecord;
use Tests\TestCase;

final class SensitiveDataLoggingTest extends TestCase
{
    public function test_allowlisted_telemetry_excludes_raw_messages_bindings_and_exception_contents(): void
    {
        $id = (string) Str::uuid();
        $record = new LogRecord(new \DateTimeImmutable, 'api', Level::Error, 'secret token', [
            'request_id' => $id,
            'status' => 500,
            'exception' => new \RuntimeException('secret'),
            'bindings' => ['secret'],
            'url' => 'https://example.test?signature=secret',
            'duration_ms' => 'secret',
        ], ['secret']);
        $safe = (new SensitiveDataRedactor)($record);
        $this->assertSame('application.exception', $safe->message);
        $this->assertSame($id, $safe->context['request_id']);
        $this->assertSame(500, $safe->context['status']);
        $this->assertStringNotContainsString('secret', json_encode($safe->toArray(), JSON_THROW_ON_ERROR));
    }
}
