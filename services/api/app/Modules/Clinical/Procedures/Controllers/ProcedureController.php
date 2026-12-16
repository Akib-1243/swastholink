<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Procedures\Controllers;

use App\Modules\Clinical\PatientRecords\Controllers\ClinicalEntryController;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\Procedures\Models\Procedure;
use App\Modules\Clinical\Procedures\Requests\StoreProcedureRequest;
use App\Modules\Clinical\Procedures\Resources\ProcedureResource;
use Illuminate\Http\JsonResponse;

final class ProcedureController extends ClinicalEntryController
{
    public function store(StoreProcedureRequest $request): JsonResponse
    {
        return $this->create($request);
    }

    public function amend(StoreProcedureRequest $request, string $id): JsonResponse
    {
        return $this->correct($request, $id);
    }

    protected function entry(): ClinicalEntry
    {
        return new Procedure;
    }

    protected function resource(): string
    {
        return ProcedureResource::class;
    }
}
