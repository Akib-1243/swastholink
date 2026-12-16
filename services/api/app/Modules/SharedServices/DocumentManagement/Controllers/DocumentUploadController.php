<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\DocumentManagement\Controllers;

use App\Modules\SharedServices\DocumentManagement\Actions\CompleteDocumentUpload;
use App\Modules\SharedServices\DocumentManagement\Requests\InitiateDocumentUploadRequest;
use App\Modules\SharedServices\DocumentManagement\Services\DocumentAccessService;
use Illuminate\Http\JsonResponse;

final class DocumentUploadController
{
    public function __invoke(InitiateDocumentUploadRequest $request, DocumentAccessService $access, CompleteDocumentUpload $upload): JsonResponse
    {
        $patient = $access->patientFor($request->user());

        $document = $upload->handle($request, $patient);

        return response()->json(['id' => $document->id, 'scan_status' => $document->scan_status], 201);
    }
}
