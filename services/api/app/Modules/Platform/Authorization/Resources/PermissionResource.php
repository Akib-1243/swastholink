<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Resources;

use App\Modules\Platform\Authorization\Models\Capability;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Capability
 */
final class PermissionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Capability $capability */
        $capability = $this->resource;

        return [
            'id' => $capability->id,
            'code' => $capability->code,
            'description' => $capability->description,
        ];
    }
}
