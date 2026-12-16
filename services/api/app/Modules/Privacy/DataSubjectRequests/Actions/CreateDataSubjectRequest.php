<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataSubjectRequests\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\DataSubjectRequests\Enums\DataRequestStatus;
use App\Modules\Privacy\DataSubjectRequests\Models\DataSubjectRequest;
use App\Modules\Privacy\DataSubjectRequests\Requests\StoreDataSubjectRequestRequest;

/** Call inside a transaction. */
final class CreateDataSubjectRequest
{
    /** Provisional. The time limit still needs legal approval. */
    private const int DAYS_TO_ANSWER = 30;

    public function __construct(private AuditService $audit) {}

    public function handle(StoreDataSubjectRequestRequest $request): DataSubjectRequest
    {
        /** @var User $actor */
        $actor = $request->user();
        // Locking the account makes a repeated request see the first one.
        User::query()->whereKey($actor->id)->lockForUpdate()->first();
        abort_if(DataSubjectRequest::query()->where('user_id', $actor->id)->where('request_type', $request->validated('requestType'))
            ->whereIn('status', [DataRequestStatus::Received, DataRequestStatus::InReview])->exists(), 409,
            'You already have an open request of this kind.');

        $data = DataSubjectRequest::query()->create([
            'user_id' => $actor->id,
            'patient_id' => $request->validated('patientId'),
            'request_type' => $request->validated('requestType'),
            'details' => $request->validated('details'),
            'due_at' => now()->addDays(self::DAYS_TO_ANSWER),
        ]);
        $this->audit->record($request, 'data_subject_request.create', 'data_subject_request', $data->id);

        return $data;
    }
}
