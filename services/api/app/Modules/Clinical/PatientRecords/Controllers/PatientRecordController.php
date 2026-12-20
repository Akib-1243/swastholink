<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Controllers;

use App\Modules\Clinical\PatientRecords\Actions\AmendClinicalRecord;
use App\Modules\Clinical\PatientRecords\Actions\CreatePatientRecord;
use App\Modules\Clinical\PatientRecords\Actions\SignClinicalRecord;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\PatientRecords\Queries\LongitudinalClinicalRecordQuery;
use App\Modules\Clinical\PatientRecords\Requests\AmendClinicalRecordRequest;
use App\Modules\Clinical\PatientRecords\Requests\SignClinicalRecordRequest;
use App\Modules\Clinical\PatientRecords\Requests\StorePatientRecordRequest;
use App\Modules\Clinical\PatientRecords\Resources\ClinicalRecordSignatureResource;
use App\Modules\Clinical\PatientRecords\Resources\PatientRecordResource;
use App\Modules\Clinical\PatientRecords\Services\ClinicalRecordAccessLog;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use App\Shared\Http\Timestamp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class PatientRecordController
{
    public function __construct(
        private LongitudinalClinicalRecordQuery $records,
        private ClinicalRecordAccessLog $log,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'uuid'],
            'patientId' => ['sometimes', 'nullable', 'uuid'],
            'recordKind' => ['sometimes', 'nullable', Rule::enum(ClinicalRecordKind::class)],
        ]);
        $page = $this->records->paginate($request->user(), $filters, Page::size($request));
        $this->log->opened($request, $page->items());

        return Page::response($request, $page, PatientRecordResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->records->readableBy($request->user())->findOrFail($id);
        $this->log->opened($request, [$record]);

        return $this->respond($request, $record);
    }

    public function store(StorePatientRecordRequest $request, CreatePatientRecord $action): JsonResponse
    {
        $record = $action->handleEmpty($request->user(), (string) $request->validated('patientId'), (string) $request->validated('workspaceId'),
            ClinicalRecordKind::from((string) $request->validated('recordKind')), Timestamp::from($request, 'eventAt') ?? now());
        $this->audit->record($request, 'clinical.record.create', 'clinical_record', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record, 201);
    }

    /** Correcting needs both rights: reading the record and writing it. */
    public function amend(AmendClinicalRecordRequest $request, string $id, AmendClinicalRecord $action): JsonResponse
    {
        $record = $this->records->readableBy($request->user())->findOrFail($id);
        // The module of its kind also checks and keeps the medical content.
        abort_if($record->has_content, 409, 'Correct this record through its medical entry.');
        $action->handle($request->user(), $record, $request->integer('version'), (string) $request->validated('reasonCode'), Timestamp::from($request, 'eventAt'), $request->boolean('enteredInError'));
        $this->audit->record($request, 'clinical.record.amend', 'clinical_record', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** A clinician signs the current version. The signature keeps who, when and the content hash. */
    public function sign(SignClinicalRecordRequest $request, string $id, SignClinicalRecord $action): JsonResponse
    {
        $record = $this->records->readableBy($request->user())->findOrFail($id);
        $signature = $action->handle($request->user(), $record, $request->integer('version'));
        $signature->load('signer.professional');

        return response()->json((new ClinicalRecordSignatureResource($signature))->resolve($request), $signature->wasRecentlyCreated ? 201 : 200);
    }

    private function respond(Request $request, PatientRecord $record, int $status = 200): JsonResponse
    {
        $record->load([...PatientRecord::SHOWN_WITH, 'amendments.author.professional']);

        return response()->json((new PatientRecordResource($record))->resolve($request), $status);
    }
}
