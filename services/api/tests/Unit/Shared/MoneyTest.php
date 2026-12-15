<?php

namespace Tests\Unit\Shared;

use App\Shared\ValueObjects\Money;
use PHPUnit\Framework\TestCase;

final class MoneyTest extends TestCase
{
    public function test_exact_representation(): void
    {
        self::assertSame(['amount' => '123.450', 'currency' => 'BDT'], (new Money('123.450', 'BDT'))->jsonSerialize());
    }

    public function test_rejects_exponent(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Money('1e3', 'BDT');
    }

    public function test_minor_units_round_trip_without_floats(): void
    {
        foreach ([['0.05', 5], ['10', 1000], ['10.5', 1050], ['999999999.99', 99999999999]] as [$amount, $minor]) {
            $this->assertSame($minor, (new Money($amount, 'BDT'))->minor());
        }
        $this->assertSame('0.05', Money::fromMinor(5, 'BDT')->amount);
        $this->assertSame('1050.00', Money::fromMinor(105000, 'BDT')->amount);
    }
}
