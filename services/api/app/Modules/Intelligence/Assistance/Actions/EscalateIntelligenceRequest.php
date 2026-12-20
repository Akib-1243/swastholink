<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Actions;

use App\Modules\Intelligence\Assistance\Enums\IntelligenceRequestStatus;
use App\Modules\Intelligence\Assistance\Events\IntelligenceReviewRequired;
use App\Modules\Intelligence\Assistance\Models\IntelligenceRequest;
use App\Modules\Intelligence\Assistance\Policies\IntelligenceRequestPolicy;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Marks one request for a clinician to look at and raises the review event. */
final class EscalateIntelligenceRequest
{
    public function __construct(private IntelligenceRequestPolicy $policy, private AuditService $audit) {}

    public function handle(Request $request, string $id, string $reason = 'review_required'): IntelligenceRequest
    {
        /** @var User $actor */
        $actor = $request->user();

        return DB::transaction(function () use ($request, $actor, $id, $reason): IntelligenceRequest {
            /** @var IntelligenceRequest $row */
            $row = IntelligenceRequest::query()->lockForUpdate()->findOrFail($id);
            abort_unless($this->policy->view($actor, $row->requester_id), 404);
            abort_if(in_array($row->status, ['completed', 'failed', 'cancelled', 'escalated'], true), 409);
            $code = substr($reason, 0, 64);
            $row->forceFill([
                'status' => IntelligenceRequestStatus::Escalated->value,
                'error_code' => $code,
                'version' => (int) $row->version + 1,
                'finished_at' => now(),
            ])->save();
            $this->audit->record($request, 'ai.request.escalate', 'ai_request', $row->id);
            IntelligenceReviewRequired::dispatch($row->id, $code);

            return $row->refresh();
        });
    }
}
