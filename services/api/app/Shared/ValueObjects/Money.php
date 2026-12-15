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

    /** For currencies with two decimal places, which is every currency accepted today. */
    public static function fromMinor(int $minor, string $currency): self
    {
        return new self(sprintf('%d.%02d', intdiv($minor, 100), $minor % 100), $currency);
    }

    /** Whole units and cents are read as text, so no amount passes through a float. */
    public function minor(): int
    {
        [$whole, $cents] = [...explode('.', $this->amount), ''];

        return (int) $whole * 100 + (int) str_pad($cents, 2, '0');
    }

    public function jsonSerialize(): array
    {
        return ['amount' => $this->amount, 'currency' => $this->currency];
    }
}
