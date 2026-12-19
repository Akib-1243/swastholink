<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalDocuments\Controllers;

use App\Modules\Clinical\ClinicalDocuments\Actions\AmendClinicalDocument;
use App\Modules\Clinical\ClinicalDocuments\Actions\CreateClinicalDocument;
use App\Modules\Clinical\ClinicalDocuments\Queries\ClinicalDocumentQuery;
use App\Modules\Clinical\ClinicalDocuments\Requests\AmendClinicalDocumentRequest;
use App\Modules\Clinical\ClinicalDocuments\Requests\StoreClinicalDocumentRequest;
use App\Modules\Clinical\ClinicalDocuments\Resources\ClinicalDocumentResource;
use App\Modules\Clinical\PatientRecords\Services\ClinicalRecordAccessLog;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** SL-API-169..172: documents filed into patient records. */
final class ClinicalDocumentController
{
    public function __construct(
        private ClinicalDocumentQuery $documents,
        private ClinicalRecordAccessLog $log,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate(['workspaceId' => ['sometimes', 'uuid'], 'patientId' => ['sometimes', 'nullable', 'uuid']]);
        $page = $this->documents->paginate($this->user($request), $filters['workspaceId'] ?? null, $filters['patientId'] ?? null, Page::size($request));
        $this->log->opened($request, array_filter(array_map(fn ($filed) => $filed->record, $page->items())));

        return Page::response($request, $page, ClinicalDocumentResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $workspace = $request->validate(['workspaceId' => ['sometimes', 'uuid']])['workspaceId'] ?? null;
        $filed = $this->documents->readable($this->user($request), $workspace)->findOrFail($id);
        $this->log->opened($request, array_filter([$filed->record]));

        return response()->json((new ClinicalDocumentResource($filed))->resolve($request));
    }

    public function store(StoreClinicalDocumentRequest $request, CreateClinicalDocument $create): JsonResponse
    {
        $filed = $create->handle($this->user($request), $request->validated('documentId'), $request->validated('recordId'));
        $this->audit->record($request, 'clinical_document.create', 'clinical_document', $filed->id, workspaceId: $filed->record->workspace_id);

        return response()->json((new ClinicalDocumentResource($filed))->resolve($request), 201);
    }

    public function amend(AmendClinicalDocumentRequest $request, AmendClinicalDocument $amend, string $id): JsonResponse
    {
        $filed = $this->documents->readable($this->user($request))->findOrFail($id);
        $filed = $amend->handle($this->user($request), $filed, $request->validated());
        $this->audit->record($request, 'clinical_document.amend', 'clinical_document', $filed->id, workspaceId: $filed->record->workspace_id);

        return response()->json((new ClinicalDocumentResource($filed))->resolve($request));
    }

    private function user(Request $request): User
    {
        /** @var User */
        return $request->user();
    }
}
