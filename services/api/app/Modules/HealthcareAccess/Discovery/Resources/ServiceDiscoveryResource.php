<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Discovery\Resources;

use App\Modules\Diagnostics\TestCatalog\Models\DiagnosticTest;
use App\Modules\HealthcareAccess\ServiceCatalog\Models\HealthcareService;
use App\Modules\HealthcareNetwork\Specialties\Models\Specialty;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** A specialty, service or test as a visitor sees it. */
final class ServiceDiscoveryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Specialty|HealthcareService|DiagnosticTest $entry */
        $entry = $this->resource;

        return [
            'id' => $entry->id,
            'name' => $entry->name,
            'slug' => $entry->slug,
            ...($entry instanceof Specialty ? [
                'description' => $entry->description,
                'iconKey' => $entry->icon_key,
                'commonProblems' => $entry->commonProblems(),
                'parent' => $entry->parent_id === null ? null : ['name' => $entry->parent?->name, 'slug' => $entry->parent?->slug],
            ] : []),
            ...($entry instanceof HealthcareService ? ['description' => $entry->description] : []),
            ...($entry instanceof DiagnosticTest ? ['specimenType' => $entry->specimen_type] : []),
        ];
    }
}
