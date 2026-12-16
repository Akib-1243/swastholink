<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Controllers;

use App\Modules\Intelligence\Assistance\Services\DocumentExtractionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class IntelligenceReviewController
{
    public function index(Request $request, DocumentExtractionService $extraction): JsonResponse
    {
        $payload = $request->validate(['document_id' => ['required', 'uuid']]);

        return response()->json(['result' => $extraction->latest($request->user(), $payload['document_id'])]);
    }

    public function show(Request $request, string $id, DocumentExtractionService $extraction): JsonResponse
    {
        return response()->json($extraction->show($request->user(), $id));
    }

    public function store(Request $request, DocumentExtractionService $extraction): JsonResponse
    {
        $payload = $request->validate([
            'output_id' => ['required', 'uuid'],
            'version' => ['required', 'integer', 'min:1'],
            'decision' => ['required', 'in:approved,rejected'],
            'corrected_text' => ['prohibited_unless:decision,approved', 'sometimes', 'required', 'string', 'max:12000'],
        ]);

        return response()->json($extraction->review($request, $payload));
    }
}
