<?php

namespace Tests\Unit\Shared;

use App\Shared\ValueObjects\DateRange;
use PHPUnit\Framework\TestCase;

final class DateRangeTest extends TestCase
{
    public function test_half_open_range(): void
    {
        $a = new \DateTimeImmutable('2026-01-01T00:00:00Z');
        $b = $a->modify('+1 day');
        $r = new DateRange($a, $b);
        self::assertTrue($r->contains($a));
        self::assertFalse($r->contains($b));
    }

    public function test_rejects_empty_range(): void
    {
        $a = new \DateTimeImmutable('2026-01-01T00:00:00Z');
        $this->expectException(\InvalidArgumentException::class);
        new DateRange($a, $a);
    }
}
