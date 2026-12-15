<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Discovery\Resources;

use App\Modules\HealthcareAccess\HealthcarePackages\Models\HealthcarePackage;
use App\Modules\HealthcareAccess\HealthcarePackages\Resources\HealthcarePackageResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin HealthcarePackage
 */
final class PublicPackageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var HealthcarePackage $package */
        $package = $this->resource;

        return HealthcarePackageResource::publicDetails($package);
    }
}
