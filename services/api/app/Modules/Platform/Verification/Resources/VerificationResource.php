<?php

declare(strict_types=1);

namespace App\Modules\Platform\Verification\Resources;

use App\Modules\Platform\Verification\Models\VerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin VerificationRequest
 */
final class VerificationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var VerificationRequest $vr */
        $vr = $this->resource;
        $vr->loadMissing(VerificationRequest::SUBJECT);
        $credential = $vr->professionalCredential;
        $professional = $vr->subjectUser?->professional;
        $healthcare = $vr->organization?->healthcareOrganization;

        return [
            'id' => $vr->id,
            'subjectType' => $vr->organization_id !== null ? 'organization' : 'professional',
            'subjectId' => $vr->organization_id ?? (string) $vr->subject_user_id,
            'subjectName' => $vr->organization_id !== null
                ? (string) $vr->organization?->name
                : (string) ($professional->public_name ?? $vr->subjectUser?->name),
            'subjectCategory' => $vr->organization_id !== null ? $healthcare?->organization_type : $professional?->profession_code,
            // Current standing, which a later decision can change after this request was approved.
            'subjectVerified' => $vr->organization_id !== null
                ? $healthcare?->publication_status === 'published'
                : $credential?->status === 'verified',
            'credential' => $credential === null ? null : [
                'issuer' => $credential->issuer,
                'credentialType' => $credential->credential_type,
                'identifier' => $credential->identifier,
            ],
            'requestedByMe' => $vr->requested_by === $request->user()?->getKey(),
            'professionalCredentialId' => $vr->professional_credential_id,
            'status' => $vr->status,
            'reasonCode' => $vr->reason_code,
            'decisionAt' => $vr->decision_at?->toIso8601ZuluString(),
            'createdAt' => $vr->created_at?->toIso8601ZuluString(),
        ];
    }
}
