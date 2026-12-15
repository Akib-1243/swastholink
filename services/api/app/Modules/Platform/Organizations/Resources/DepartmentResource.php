<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Resources;

use App\Modules\Platform\Organizations\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Department
 */
final class DepartmentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Department $department */
        $department = $this->resource;

        return [
            'id' => $department->id,
            'organizationId' => $department->organization_id,
            'name' => $department->name,
            'code' => $department->code,
            'status' => $department->status,
        ];
    }
}
