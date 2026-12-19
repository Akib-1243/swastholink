<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Scheduling\Enums;

/**
 * The states a generated slot may be in.
 *
 * A slot is `open` until the provider blocks it or every place in it is taken.
 * `cancelled` marks a slot the provider withdrew after patients had already seen it.
 */
enum SlotStatus: string
{
    case Open = 'open';
    case Blocked = 'blocked';
    case Cancelled = 'cancelled';

    /** Whether a patient may still book this slot. */
    public function isBookable(): bool
    {
        return $this === self::Open;
    }
}
