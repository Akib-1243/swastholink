<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\FamilyHealth\Resources;

use App\Modules\PersonalHealth\FamilyHealth\Models\FamilyMember;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin FamilyMember
 */
final class FamilyMemberResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var FamilyMember $member */
        $member = $this->resource;

        return [
            'id' => $member->id,
            'version' => $member->version,
            'patientId' => $member->patient_id,
            'displayName' => $member->display_name,
            'relationshipType' => $member->relationship_type->value,
            'relationshipLabel' => $member->relationship_type->label(),
            'phone' => $member->phone,
            'email' => $member->email,
            'isEmergencyContact' => $member->is_emergency_contact,
            'isEmergencyPrimary' => $member->is_emergency_primary,
            'notes' => $member->notes,
            'revokedAt' => $member->revoked_at?->toIso8601ZuluString(),
            'createdAt' => $member->created_at?->toIso8601ZuluString(),
        ];
    }
}
