<?php

declare(strict_types=1);

namespace Tests\Feature\Support;

/**
 * Outbox payloads are stored as JSONB on PostgreSQL, which does not preserve
 * object key insertion order. These assertions still check exact values and
 * types while ignoring only that order.
 */
trait AssertsOutboxPayload
{
    /**
     * @param  array<array-key, mixed>  $expected
     */
    protected function assertSamePayload(array $expected, mixed $actual): void
    {
        $this->assertIsArray($actual);
        $this->assertSame($this->sortPayloadKeys($expected), $this->sortPayloadKeys($actual));
    }

    /**
     * @param  array<array-key, mixed>  $payload
     * @return array<array-key, mixed>
     */
    private function sortPayloadKeys(array $payload): array
    {
        ksort($payload);
        foreach ($payload as $key => $value) {
            if (is_array($value)) {
                $payload[$key] = $this->sortPayloadKeys($value);
            }
        }

        return $payload;
    }
}
