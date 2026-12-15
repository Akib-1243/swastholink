<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Allergies\Controllers;

use App\Modules\Clinical\Allergies\Models\Allergy;
use App\Modules\Clinical\Allergies\Requests\StoreAllergyRequest;
use App\Modules\Clinical\Allergies\Resources\AllergyResource;
use App\Modules\Clinical\PatientRecords\Controllers\ClinicalEntryController;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use Illuminate\Http\JsonResponse;

final class AllergyController extends ClinicalEntryController
{
    public function store(StoreAllergyRequest $request): JsonResponse
    {
        return $this->create($request);
    }

    public function amend(StoreAllergyRequest $request, string $id): JsonResponse
    {
        return $this->correct($request, $id);
    }

    protected function entry(): ClinicalEntry
    {
        return new Allergy;
    }

    protected function resource(): string
    {
        return AllergyResource::class;
    }
}
