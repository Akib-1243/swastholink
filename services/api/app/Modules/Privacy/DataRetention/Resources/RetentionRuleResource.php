<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataRetention\Resources;

use App\Modules\Privacy\DataRetention\Models\RetentionRule;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin RetentionRule
 */
final class RetentionRuleResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var RetentionRule $rule */
        $rule = $this->resource;

        return [
            'id' => $rule->id,
            'recordKind' => $rule->record_kind,
            'jurisdiction' => $rule->jurisdiction,
            'policyVersion' => $rule->policy_version,
            'retentionDays' => $rule->retention_days,
            'action' => $rule->action,
            'legalBasis' => $rule->legal_basis,
            'approvedBy' => $rule->approver?->name,
            'status' => $rule->status->value,
            'version' => $rule->version,
        ];
    }
}
