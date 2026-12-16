<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Controllers;

use App\Modules\Intelligence\Assistance\Services\DocumentExtractionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class IntelligenceRequestController
{
    public function store(Request $request, DocumentExtractionService $extraction): JsonResponse
    {
        $payload = $request->validate([
            'task_type' => ['required', 'in:document_extraction'],
            'document_id' => ['required', 'uuid'],
        ]);

        return response()->json($extraction->start($request, $payload['document_id']), 201);
    }
}
