<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\FamilyHealth\Resources;

use App\Modules\PersonalHealth\FamilyHealth\Models\PatientDelegate;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin PatientDelegate
 */
final class PatientDelegateResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var PatientDelegate $delegate */
        $delegate = $this->resource;
        $status = $delegate->relationshipStatus();

        return [
            'id' => $delegate->id,
            'version' => $delegate->version,
            'patientId' => $delegate->patient_id,
            'familyMemberId' => $delegate->family_member_id,
            'familyMemberName' => $delegate->familyMember?->display_name,
            'delegateUserId' => $delegate->delegate_user_id,
            'relationshipType' => $delegate->relationship_type,
            'validFrom' => $delegate->valid_from->toIso8601ZuluString(),
            'validUntil' => $delegate->valid_until?->toIso8601ZuluString(),
            'revokedAt' => $delegate->revoked_at?->toIso8601ZuluString(),
            'status' => $status->value,
            'statusLabel' => $status->label(),
            'invitationSentAt' => $delegate->invitation_sent_at?->toIso8601ZuluString(),
            'expiresAt' => $delegate->expires_at?->toIso8601ZuluString(),
            'acceptedAt' => $delegate->accepted_at?->toIso8601ZuluString(),
            'declinedAt' => $delegate->declined_at?->toIso8601ZuluString(),
            'createdAt' => $delegate->created_at?->toIso8601ZuluString(),
        ];
    }
}
