<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Referrals\Requests;

use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\PatientRecords\Requests\ClinicalEntryRequest;
use App\Modules\Clinical\Referrals\Enums\ReferralStatus;
use App\Modules\Clinical\Referrals\Models\Referral;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries\ProviderWorkspaceQuery;
use App\Modules\HealthcareNetwork\Professionals\Queries\VerifiedProfessionalQuery;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

final class StoreReferralRequest extends ClinicalEntryRequest
{
    /** The sender is always the signed-in professional. */
    public function attributesToSave(): array
    {
        $sender = app(ProviderAccess::class)->professional($this->actor());
        abort_if($sender === null, 403, 'Only a licensed professional can refer a patient.');

        return [...parent::attributesToSave(), 'referring_professional_id' => $sender->id];
    }

    public function checkAgainst(PatientRecord $record, ?ClinicalEntry $current): void
    {
        parent::checkAgainst($record, $current);
        $attributes = $this->attributesToSave();
        $workspaceId = $attributes['recipient_workspace_id'] ?? null;
        if ($workspaceId !== null && ! app(ProviderWorkspaceQuery::class)->reviewed()->whereKey($workspaceId)->exists()) {
            throw ValidationException::withMessages(['recipientWorkspaceId' => ['This provider is not available.']]);
        }
        $professionalId = $attributes['recipient_professional_id'] ?? null;
        if ($professionalId !== null && ! app(VerifiedProfessionalQuery::class)->published()->whereKey($professionalId)->exists()) {
            throw ValidationException::withMessages(['recipientProfessionalId' => ['This provider is not available.']]);
        }
        abort_if($professionalId === $attributes['referring_professional_id'], 409, 'You cannot refer a patient to yourself.');

        // The reason is encrypted, so a repeated request is found by its recipient.
        $open = Referral::query()->where('recipient_workspace_id', $workspaceId)->where('recipient_professional_id', $professionalId)
            ->where('recipient_name', $attributes['recipient_name'] ?? null)->where('specialty_id', $attributes['specialty_id'] ?? null)
            ->whereIn('status', [ReferralStatus::Sent, ReferralStatus::Accepted])
            ->whereHas('record', fn ($q) => $q->where('patient_id', $record->patient_id)->where('workspace_id', $record->workspace_id))->exists();
        abort_if($open, 409, 'This patient already has an open referral to this provider.');
    }

    protected function contentRules(): array
    {
        return [
            'encounterId' => ['sometimes', 'nullable', 'uuid'],
            'recipientWorkspaceId' => ['sometimes', 'nullable', 'uuid'],
            'recipientProfessionalId' => ['sometimes', 'nullable', 'uuid'],
            // Only for a provider who is not on SwasthoLink.
            'recipientName' => ['required_without_all:recipientWorkspaceId,recipientProfessionalId', 'prohibits:recipientWorkspaceId,recipientProfessionalId', 'string', 'max:200'],
            'specialtyId' => ['sometimes', 'nullable', 'uuid', Rule::exists('specialties', 'id')->where('status', 'active')],
            'urgency' => ['required', Rule::in(Referral::URGENCIES)],
            'reason' => ['required', 'string', 'max:5000'],
        ];
    }

    protected function columns(): array
    {
        return ['encounterId' => 'encounter_id', 'recipientWorkspaceId' => 'recipient_workspace_id', 'recipientProfessionalId' => 'recipient_professional_id',
            'recipientName' => 'recipient_name', 'specialtyId' => 'specialty_id', 'urgency' => 'urgency', 'reason' => 'reason'];
    }
}
