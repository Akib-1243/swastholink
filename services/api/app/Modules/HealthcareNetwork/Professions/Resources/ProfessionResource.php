<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professions\Resources;

use App\Modules\HealthcareNetwork\Professions\Models\Profession;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Profession
 */
final class ProfessionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Profession $profession */
        $profession = $this->resource;

        return [
            'id' => $profession->id,
            'code' => $profession->code,
            'name' => $profession->name,
            'slug' => $profession->slug,
            'regulatorCode' => $profession->regulator_code,
            'status' => $profession->status,
            'version' => $profession->version,
        ];
    }
}
