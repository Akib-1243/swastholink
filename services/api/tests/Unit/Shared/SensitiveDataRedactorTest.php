<?php

declare(strict_types=1);

namespace Tests\Unit\Shared;

use App\Shared\Security\SensitiveDataRedactor;
use Monolog\Level;
use Monolog\LogRecord;
use Tests\TestCase;

final class SensitiveDataRedactorTest extends TestCase
{
    public function test_malformed_correlation_ids_and_negative_timings_are_omitted(): void
    {
        $record = new LogRecord(new \DateTimeImmutable, 'api', Level::Info, 'http.completed', [
            'request_id' => 'synthetic@example.test', 'duration_ms' => -1, 'status' => 200,
        ]);
        $safe = (new SensitiveDataRedactor)($record);
        $this->assertArrayNotHasKey('request_id', $safe->context);
        $this->assertArrayNotHasKey('duration_ms', $safe->context);
        $this->assertSame('http.completed', $safe->message);
        $this->assertSame(200, $safe->context['status']);
    }
}
