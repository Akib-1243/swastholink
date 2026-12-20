<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Jobs;

use App\Modules\Intelligence\Assistance\Contracts\IntelligenceGateway;
use App\Modules\Intelligence\Assistance\Enums\IntelligenceRequestStatus;
use App\Modules\Intelligence\Assistance\Events\IntelligenceRequestFailed;
use App\Modules\Intelligence\Assistance\Models\IntelligenceRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/** One bounded attempt to move a queued intelligence request forward. */
final class ProcessIntelligenceRequest implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 1;

    public function __construct(public readonly string $requestId) {}

    public function handle(IntelligenceGateway $gateway): void
    {
        $row = IntelligenceRequest::query()->find($this->requestId);
        if ($row === null || $row->status !== IntelligenceRequestStatus::Queued->value) {
            return;
        }
        $row->forceFill([
            'status' => IntelligenceRequestStatus::Processing->value,
            'version' => (int) $row->version + 1,
        ])->save();
        if (! config('intelligence.enabled') || ! $gateway->health($row->id)) {
            $row->forceFill([
                'status' => IntelligenceRequestStatus::Failed->value,
                'error_code' => 'ai_unavailable',
                'version' => (int) $row->version + 1,
                'finished_at' => now(),
            ])->save();
            IntelligenceRequestFailed::dispatch($row->id, 'ai_unavailable');

            return;
        }
        $row->forceFill([
            'status' => IntelligenceRequestStatus::Completed->value,
            'version' => (int) $row->version + 1,
            'finished_at' => now(),
        ])->save();
    }
}
