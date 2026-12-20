<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Jobs;

use App\Modules\Intelligence\Assistance\Enums\IntelligenceRequestStatus;
use App\Modules\Intelligence\Assistance\Events\IntelligenceRequestFailed;
use App\Modules\Intelligence\Assistance\Models\IntelligenceRequest;

/** Closes requests that stayed in processing for longer than fifteen minutes. */
final class ReconcileIntelligenceTasks
{
    public function handle(): int
    {
        $stale = IntelligenceRequest::query()
            ->where('status', IntelligenceRequestStatus::Processing->value)
            ->where('updated_at', '<', now()->subMinutes(15))
            ->get();
        foreach ($stale as $row) {
            $row->forceFill([
                'status' => IntelligenceRequestStatus::Failed->value,
                'error_code' => 'timeout',
                'version' => (int) $row->version + 1,
                'finished_at' => now(),
            ])->save();
            IntelligenceRequestFailed::dispatch($row->id, 'timeout');
        }

        return $stale->count();
    }
}
