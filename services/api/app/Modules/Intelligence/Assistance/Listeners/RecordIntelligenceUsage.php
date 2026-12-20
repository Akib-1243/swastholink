<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Listeners;

use App\Modules\Intelligence\Assistance\Events\IntelligenceResultReceived;
use App\Modules\Intelligence\Assistance\Models\IntelligenceUsage;
use App\Modules\Intelligence\Assistance\Services\IntelligenceUsageService;

/** Records one usage row when a result arrives and none exists yet. */
final class RecordIntelligenceUsage
{
    public function __construct(private IntelligenceUsageService $usage) {}

    public function handle(IntelligenceResultReceived $event): void
    {
        if (! IntelligenceUsage::query()->where('ai_request_id', $event->requestId)->exists()) {
            $this->usage->record($event->requestId, null, null, null);
        }
    }
}
