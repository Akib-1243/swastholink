<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Events;

use App\Modules\Privacy\ConsentManagement\Models\Consent;

/** Raised once for each consent whose end date has passed, by the expiry job. */
final class ConsentExpired
{
    public function __construct(public readonly Consent $consent) {}
}
