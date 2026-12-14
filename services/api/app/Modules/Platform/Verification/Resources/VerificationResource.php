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

        return [
            'id' => $vr->id,
            'subjectType' => $vr->organization_id !== null ? 'organization' : 'professional',
            'subjectId' => $vr->organization_id ?? (string) $vr->subject_user_id,
            'professionalCredentialId' => $vr->professional_credential_id,
            'status' => $vr->status,
            'reasonCode' => $vr->reason_code,
            'decisionAt' => $vr->decision_at?->toIso8601ZuluString(),
            'createdAt' => $vr->created_at?->toIso8601ZuluString(),
        ];
    }
}
