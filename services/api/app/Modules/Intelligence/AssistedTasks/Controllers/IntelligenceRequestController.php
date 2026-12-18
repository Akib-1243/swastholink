<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedTasks\Controllers;

use App\Modules\Intelligence\Assistance\Services\DocumentExtractionService;
use App\Modules\Intelligence\Assistance\Services\FictionalExamples;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class IntelligenceRequestController
{
    public function __construct(private FictionalExamples $examples) {}

    public function index(Request $request, DocumentExtractionService $extraction): JsonResponse
    {
        if ($request->has('workspace_id')) {
            return $this->examples->index($request, 'clinical_intelligence');
        }

        $page = $request->validate(['page' => 'sometimes|integer|min:1|max:10000'])['page'] ?? 1;
        $tasks = $extraction->tasks($request->user())->simplePaginate(20, ['*'], 'page', (int) $page);

        return response()->json(['items' => $tasks->items(), 'more' => $tasks->hasMorePages()]);
    }

    public function show(Request $request, string $id, DocumentExtractionService $extraction): JsonResponse
    {
        if ($request->has('workspace_id')) {
            return $this->examples->show($request, 'clinical_intelligence');
        }

        return response()->json($extraction->tasks($request->user())->where('r.id', $id)->firstOrFail());
    }

    public function store(Request $request, DocumentExtractionService $extraction): JsonResponse
    {
        if ($request->has('workspace_id')) {
            return $this->examples->create($request, 'clinical_intelligence');
        }

        $payload = $request->validate([
            'task_type' => ['required', 'in:document_extraction'],
            'document_id' => ['required', 'uuid'],
        ]);

        return response()->json($extraction->start($request, $payload['document_id']), 201);
    }
}
