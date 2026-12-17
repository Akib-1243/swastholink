<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationCatalog\Actions;

use App\Modules\MedicationManagement\MedicationCatalog\Models\MedicationCatalog;
use App\Modules\MedicationManagement\MedicationCatalog\Requests\StoreMedicationCatalogRequest;

final class CreateMedicationCatalog
{
    public function handle(StoreMedicationCatalogRequest $request): MedicationCatalog
    {
        return MedicationCatalog::query()->create($request->attributesToSave());
    }
}
