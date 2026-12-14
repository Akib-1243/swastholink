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
}
