<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CarePrograms\Resources;

use App\Modules\CareDelivery\CarePrograms\Models\CareProgram;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class CareProgramResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var CareProgram $program */
        $program = $this->resource;

        return [
            'id' => $program->id,
            'workspaceId' => $program->workspace_id,
            'name' => $program->name,
            'description' => $program->description,
            'conditionCode' => $program->condition_code,
            'status' => $program->status->value,
            'version' => $program->version,
            'createdAt' => $program->created_at?->toIso8601ZuluString(),
        ];
    }
}
