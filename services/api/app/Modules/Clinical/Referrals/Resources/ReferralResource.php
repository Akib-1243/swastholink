<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Referrals\Resources;

use App\Modules\Clinical\PatientRecords\Resources\ClinicalEntryResource;
use App\Modules\Clinical\Referrals\Models\Referral;

/**
 * `version` is the version to send with a status change, not `record.version`.
 *
 * @mixin Referral
 */
final class ReferralResource extends ClinicalEntryResource
{
    public function content(): array
    {
        /** @var Referral $referral */
        $referral = $this->resource;

        return [
            'encounterId' => $referral->encounter_id,
            'referringProfessionalId' => $referral->referring_professional_id,
            'recipientWorkspaceId' => $referral->recipient_workspace_id,
            'recipientProfessionalId' => $referral->recipient_professional_id,
            'recipientName' => $referral->recipient_name,
            'specialtyId' => $referral->specialty_id,
            'urgency' => $referral->urgency,
            'reason' => $referral->reason,
            'status' => $referral->status->value,
            'answeredAt' => $referral->answered_at?->toIso8601ZuluString(),
            'appointmentId' => $referral->appointment_id,
            'version' => $referral->version,
        ];
    }
}
