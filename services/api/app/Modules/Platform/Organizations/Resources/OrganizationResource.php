<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Resources;

use App\Modules\Platform\Organizations\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Organization
 */
final class OrganizationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Organization $org */
        $org = $this->resource;

        return [
            'id' => $org->id,
            'name' => $org->name,
            'slug' => $org->slug,
            'status' => $org->status,
        ];
    }
}
