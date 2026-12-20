<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/** Raised after a person has reviewed one AI output. */
final class IntelligenceResultReviewed
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public readonly string $outputId, public readonly string $decision, public readonly string $reviewerId) {}
}
