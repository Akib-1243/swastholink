<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationCatalog\Actions;

use App\Modules\MedicationManagement\MedicationCatalog\Models\MedicationCatalog;
use App\Modules\MedicationManagement\MedicationCatalog\Requests\UpdateMedicationCatalogRequest;

/** Call inside a transaction. */
final class UpdateMedicationCatalog
{
    public function handle(UpdateMedicationCatalogRequest $request, MedicationCatalog $medication): void
    {
        $medication->changeAtVersion($request->integer('version'), $request->attributesToSave());
    }
}
