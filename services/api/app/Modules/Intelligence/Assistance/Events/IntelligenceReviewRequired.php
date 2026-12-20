<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/** Raised when a bounded intelligence request needs a clinician to look at it. */
final class IntelligenceReviewRequired
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public readonly string $requestId, public readonly string $reason) {}
}
