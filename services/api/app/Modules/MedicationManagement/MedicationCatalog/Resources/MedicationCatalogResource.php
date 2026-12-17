<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationCatalog\Resources;

use App\Modules\MedicationManagement\MedicationCatalog\Models\MedicationCatalog;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class MedicationCatalogResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var MedicationCatalog $medication */
        $medication = $this->resource;

        return [
            'id' => $medication->id,
            'codeSystem' => $medication->code_system,
            'code' => $medication->code,
            'genericName' => $medication->generic_name,
            'brandName' => $medication->brand_name,
            'strength' => $medication->strength,
            'form' => $medication->form,
            'routeCode' => $medication->route_code,
            'manufacturer' => $medication->manufacturer,
            'prescriptionRequired' => $medication->needsPrescription(),
            'isAntibiotic' => $medication->is_antibiotic,
            'isControlled' => $medication->is_controlled,
            'release' => $medication->release,
            'status' => $medication->status->value,
            'version' => $medication->version,
        ];
    }
}
