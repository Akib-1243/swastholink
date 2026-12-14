<?php

declare(strict_types=1);

namespace App\Shared\ValueObjects;

final readonly class Money implements \JsonSerializable
{
    public function __construct(public string $amount, public string $currency)
    {
        if (! preg_match('/\A-?(0|[1-9][0-9]*)(\.[0-9]+)?\z/', $amount) || ! preg_match('/\A[A-Z]{3}\z/', $currency)) {
            throw new \InvalidArgumentException('Invalid money representation');
        }
    }

    public function jsonSerialize(): array
    {
        return ['amount' => $this->amount, 'currency' => $this->currency];
    }
}
