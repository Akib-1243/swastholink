<?php

declare(strict_types=1);

namespace App\Modules\Governance\RiskManagement\Resources;

use App\Modules\Governance\RiskManagement\Models\RiskRegister;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin RiskRegister
 */
final class RiskRegisterResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var RiskRegister $risk */
        $risk = $this->resource;

        return [
            'id' => $risk->id,
            'version' => $risk->version,
            'workspaceId' => $risk->workspace_id,
            'title' => $risk->title,
            'description' => $risk->description,
            'likelihood' => $risk->likelihood,
            'impact' => $risk->impact,
            'ownerId' => $risk->owner_id,
            'treatment' => $risk->treatment,
            'reviewOn' => $risk->review_on?->toIso8601ZuluString(),
            'status' => $risk->status->value,
            'createdAt' => $risk->created_at?->toIso8601ZuluString(),
        ];
    }
}
