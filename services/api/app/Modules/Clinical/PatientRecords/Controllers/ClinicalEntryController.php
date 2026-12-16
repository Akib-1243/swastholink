<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Controllers;

use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Requests\ClinicalEntryRequest;
use App\Modules\Clinical\PatientRecords\Resources\ClinicalEntryResource;
use App\Modules\Clinical\PatientRecords\Services\ClinicalEntryService;
use App\Modules\Clinical\PatientRecords\Services\ClinicalRecordAccessLog;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The same four operations for every clinical module, which names only its model and resource. */
abstract class ClinicalEntryController
{
    public function __construct(
        protected ClinicalEntryService $entries,
        protected ClinicalRecordAccessLog $log,
        protected AuditService $audit,
    ) {}

    /** A new, empty entry of this module's kind. */
    abstract protected function entry(): ClinicalEntry;

    /**
     * @return class-string<ClinicalEntryResource>
     */
    abstract protected function resource(): string;

    public function index(Request $request): JsonResponse
    {
        $linked = $this->entry()->isFillable('encounter_id');
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'uuid'],
            'patientId' => ['sometimes', 'nullable', 'uuid'],
            'encounterId' => $linked ? ['sometimes', 'nullable', 'uuid'] : ['prohibited'],
        ]);
        $page = $this->entries->paginate($request->user(), $this->entry(), [
            'patient_records.workspace_id' => $filters['workspaceId'] ?? null,
            'patient_records.patient_id' => $filters['patientId'] ?? null,
            'encounter_id' => $filters['encounterId'] ?? null,
        ], Page::size($request));
        $this->log->opened($request, array_filter(array_map(fn (ClinicalEntry $entry) => $entry->record, $page->items())));

        return Page::response($request, $page, $this->resource());
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $entry = $this->find($request, $id);
        $this->log->opened($request, array_filter([$entry->record]));

        return $this->respond($request, $entry);
    }

    protected function create(ClinicalEntryRequest $request): JsonResponse
    {
        $entry = $this->entries->create($request, $this->entry());
        $this->audit->record($request, 'clinical.record.create', 'clinical_record', $entry->record_id, workspaceId: $entry->record?->workspace_id);

        return $this->respond($request, $entry, 201);
    }

    protected function correct(ClinicalEntryRequest $request, string $id): JsonResponse
    {
        $entry = $this->find($request, $id);
        $resource = $this->resource();
        $this->entries->amend($request, $entry, fn (ClinicalEntry $current): array => (new $resource($current))->content());
        $this->audit->record($request, 'clinical.record.amend', 'clinical_record', $entry->record_id, workspaceId: $entry->record?->workspace_id);

        return $this->respond($request, $entry);
    }

    protected function find(Request $request, string $id): ClinicalEntry
    {
        $workspace = $request->validate(['workspaceId' => 'sometimes|uuid'])['workspaceId'] ?? null;

        return $this->entries->readable($request->user(), $this->entry(), $workspace)->findOrFail($id);
    }

    protected function respond(Request $request, ClinicalEntry $entry, int $status = 200): JsonResponse
    {
        $entry->load([...ClinicalEntry::SHOWN_WITH, 'record.amendments.author.professional']);
        $resource = $this->resource();

        return response()->json((new $resource($entry))->resolve($request), $status);
    }
}
