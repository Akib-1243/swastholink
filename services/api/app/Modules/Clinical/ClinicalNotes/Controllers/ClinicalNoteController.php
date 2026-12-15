<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalNotes\Controllers;

use App\Modules\Clinical\ClinicalNotes\Models\ClinicalNote;
use App\Modules\Clinical\ClinicalNotes\Requests\StoreClinicalNoteRequest;
use App\Modules\Clinical\ClinicalNotes\Resources\ClinicalNoteResource;
use App\Modules\Clinical\PatientRecords\Controllers\ClinicalEntryController;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use Illuminate\Http\JsonResponse;

final class ClinicalNoteController extends ClinicalEntryController
{
    public function store(StoreClinicalNoteRequest $request): JsonResponse
    {
        return $this->create($request);
    }

    public function amend(StoreClinicalNoteRequest $request, string $id): JsonResponse
    {
        return $this->correct($request, $id);
    }

    protected function entry(): ClinicalEntry
    {
        return new ClinicalNote;
    }

    protected function resource(): string
    {
        return ClinicalNoteResource::class;
    }
}
