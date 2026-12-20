<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Actions;

use App\Modules\Intelligence\Assistance\Enums\IntelligenceRequestStatus;
use App\Modules\Intelligence\Assistance\Models\IntelligenceRequest;
use App\Modules\Intelligence\Assistance\Policies\IntelligenceRequestPolicy;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Cancels a queued or processing request before it reaches a final state. */
final class CancelIntelligenceRequest
{
    public function __construct(private IntelligenceRequestPolicy $policy, private AuditService $audit) {}

    public function handle(Request $request, string $id): IntelligenceRequest
    {
        /** @var User $actor */
        $actor = $request->user();

        return DB::transaction(function () use ($request, $actor, $id): IntelligenceRequest {
            /** @var IntelligenceRequest $row */
            $row = IntelligenceRequest::query()->lockForUpdate()->findOrFail($id);
            abort_unless($this->policy->cancel($actor, $row->requester_id), 404);
            abort_if(in_array($row->status, ['completed', 'failed', 'cancelled', 'escalated'], true), 409);
            $row->forceFill([
                'status' => IntelligenceRequestStatus::Cancelled->value,
                'error_code' => 'cancelled',
                'version' => (int) $row->version + 1,
                'finished_at' => now(),
            ])->save();
            $this->audit->record($request, 'ai.request.cancel', 'ai_request', $row->id);

            return $row->refresh();
        });
    }
}
