<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalScopes\Resources;

use App\Modules\HealthcareNetwork\ProfessionalScopes\Models\ProfessionalScope;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ProfessionalScope
 */
final class ProfessionalScopeResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ProfessionalScope $scope */
        $scope = $this->resource;
        $specialty = $scope->specialty;

        return [
            'id' => $scope->id,
            'professional' => ['id' => $scope->professional_id, 'name' => $scope->professional?->public_name],
            'specialty' => $specialty === null ? null : ['id' => $specialty->id, 'name' => $specialty->name],
            'scopeCode' => $scope->scope_code->value,
            'status' => $scope->currentStatus()->value,
            'validUntil' => $scope->valid_until?->toIso8601ZuluString(),
            'createdAt' => $scope->created_at?->toIso8601ZuluString(),
            'version' => $scope->version,
        ];
    }
}
