<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Referrals\Controllers;

use App\Modules\Clinical\PatientRecords\Controllers\ClinicalEntryController;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\Referrals\Actions\AnswerReferral;
use App\Modules\Clinical\Referrals\Actions\CloseReferral;
use App\Modules\Clinical\Referrals\Enums\ReferralStatus;
use App\Modules\Clinical\Referrals\Models\Referral;
use App\Modules\Clinical\Referrals\Requests\ChangeReferralStatusRequest;
use App\Modules\Clinical\Referrals\Requests\StoreReferralRequest;
use App\Modules\Clinical\Referrals\Resources\ReferralResource;
use Illuminate\Http\JsonResponse;

/** A wrong referral is cancelled, not corrected, because the recipient may already have read it. */
final class ReferralController extends ClinicalEntryController
{
    public function store(StoreReferralRequest $request): JsonResponse
    {
        return $this->create($request);
    }

    public function accept(ChangeReferralStatusRequest $request, string $id, AnswerReferral $action): JsonResponse
    {
        $referral = $this->find($request, $id);
        $action->handle($request, $referral, ReferralStatus::Accepted);
        $this->audit->record($request, 'clinical.referral.accept', 'clinical_record', $referral->record_id, workspaceId: $referral->record?->workspace_id);

        return $this->respond($request, $referral);
    }

    public function decline(ChangeReferralStatusRequest $request, string $id, AnswerReferral $action): JsonResponse
    {
        $referral = $this->find($request, $id);
        $action->handle($request, $referral, ReferralStatus::Declined);
        $this->audit->record($request, 'clinical.referral.decline', 'clinical_record', $referral->record_id, workspaceId: $referral->record?->workspace_id);

        return $this->respond($request, $referral);
    }

    public function complete(ChangeReferralStatusRequest $request, string $id, CloseReferral $action): JsonResponse
    {
        $referral = $this->find($request, $id);
        $action->complete($request, $referral);
        $this->audit->record($request, 'clinical.referral.complete', 'clinical_record', $referral->record_id, workspaceId: $referral->record?->workspace_id);

        return $this->respond($request, $referral);
    }

    public function cancel(ChangeReferralStatusRequest $request, string $id, CloseReferral $action): JsonResponse
    {
        $referral = $this->find($request, $id);
        $action->cancel($request, $referral);
        $this->audit->record($request, 'clinical.referral.cancel', 'clinical_record', $referral->record_id, workspaceId: $referral->record?->workspace_id);

        return $this->respond($request, $referral);
    }

    protected function entry(): ClinicalEntry
    {
        return new Referral;
    }

    protected function resource(): string
    {
        return ReferralResource::class;
    }
}
