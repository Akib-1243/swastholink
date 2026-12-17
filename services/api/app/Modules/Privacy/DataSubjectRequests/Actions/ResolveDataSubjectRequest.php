<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataSubjectRequests\Actions;

use App\Modules\Platform\Audit\Enums\AuditAction;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Privacy\DataSubjectRequests\Enums\DataRequestStatus;
use App\Modules\Privacy\DataSubjectRequests\Models\DataSubjectRequest;
use Illuminate\Http\Request;

/**
 * Answer a data-subject request.
 *
 * The answer closes the request, so it may only be given once and only while
 * the request is still open. A refusal needs a reason, because a person whose
 * request was refused must be able to see why.
 *
 * Call inside a transaction.
 */
final class ResolveDataSubjectRequest
{
    public function __construct(private AuditService $audit) {}

    /**
     * @param  DataRequestStatus::Completed|DataRequestStatus::Refused  $status
     */
    public function handle(Request $request, DataSubjectRequest $data, DataRequestStatus $status, ?string $reasonCode): DataSubjectRequest
    {
        abort_if(
            ! in_array($status, [DataRequestStatus::Completed, DataRequestStatus::Refused], true),
            422,
        );

        abort_if(
            ! in_array($data->status, [DataRequestStatus::Received, DataRequestStatus::InReview], true),
            409,
            'This request has already been answered.',
        );

        abort_if($status === DataRequestStatus::Refused && ($reasonCode === null || $reasonCode === ''), 422, 'A refusal needs a reason.');

        $data->status = $status;
        $data->handled_by = $request->user()?->getKey();
        $data->reason_code = $reasonCode;
        $data->resolved_at = now();
        $data->version = $data->version + 1;
        $data->save();

        $this->audit->record($request,
            $status === DataRequestStatus::Completed ? AuditAction::DataSubjectRequestComplete->value : AuditAction::DataSubjectRequestRefuse->value,
            'data_subject_request', $data->id, reasonCode: 'resolved');

        return $data;
    }
}
