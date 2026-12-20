<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Listeners;

use App\Modules\Intelligence\Assistance\Events\IntelligenceReviewRequired;
use Illuminate\Support\Facades\Log;

/** Leaves a bounded, identifier-only note that a request needs clinician review. */
final class NotifyIntelligenceReviewer
{
    public function handle(IntelligenceReviewRequired $event): void
    {
        Log::notice('intelligence.review_required', [
            'request_id' => $event->requestId,
            'reason' => $event->reason,
        ]);
    }
}
