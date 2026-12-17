<?php

declare(strict_types=1);

namespace App\Modules\Governance\Policies\Resources;

use App\Modules\Governance\Policies\Models\GovernancePolicy;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin GovernancePolicy
 */
final class GovernancePolicyResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var GovernancePolicy $policy */
        $policy = $this->resource;

        return [
            'id' => $policy->id,
            'version' => $policy->version,
            'workspaceId' => $policy->workspace_id,
            'policyKey' => $policy->policy_key,
            'release' => $policy->release,
            'title' => $policy->title,
            'documentId' => $policy->document_id,
            'effectiveFrom' => $policy->effective_from?->toIso8601ZuluString(),
            'reviewOn' => $policy->review_on?->toIso8601ZuluString(),
            'status' => $policy->status->value,
            'createdAt' => $policy->created_at?->toIso8601ZuluString(),
        ];
    }
}
