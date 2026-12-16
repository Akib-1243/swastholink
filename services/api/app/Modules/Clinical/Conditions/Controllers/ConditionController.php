<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Conditions\Controllers;

use App\Modules\Clinical\Conditions\Models\Condition;
use App\Modules\Clinical\Conditions\Requests\StoreConditionRequest;
use App\Modules\Clinical\Conditions\Resources\ConditionResource;
use App\Modules\Clinical\PatientRecords\Controllers\ClinicalEntryController;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use Illuminate\Http\JsonResponse;

final class ConditionController extends ClinicalEntryController
{
    public function store(StoreConditionRequest $request): JsonResponse
    {
        return $this->create($request);
    }

    public function amend(StoreConditionRequest $request, string $id): JsonResponse
    {
        return $this->correct($request, $id);
    }

    protected function entry(): ClinicalEntry
    {
        return new Condition;
    }

    protected function resource(): string
    {
        return ConditionResource::class;
    }
}
