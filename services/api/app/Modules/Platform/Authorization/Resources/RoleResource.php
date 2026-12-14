<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Resources;

use App\Modules\Platform\Authorization\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Role
 */
final class RoleResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Role $role */
        $role = $this->resource;

        return [
            'id' => $role->id,
            'code' => $role->code,
            'name' => $role->name,
            'scope' => $role->scope,
            'capabilities' => $role->capabilities->pluck('code')->values()->all(),
        ];
    }
}
