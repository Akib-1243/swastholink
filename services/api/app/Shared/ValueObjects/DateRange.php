<?php

declare(strict_types=1);

namespace App\Shared\ValueObjects;

final readonly class DateRange
{
    public function __construct(public \DateTimeImmutable $start, public \DateTimeImmutable $end)
    {
        if ($start >= $end) {
            throw new \InvalidArgumentException('Invalid range');
        }
    }

    public function contains(\DateTimeImmutable $instant): bool
    {
        return $instant >= $this->start && $instant < $this->end;
    }
}
