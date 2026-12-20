<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Controllers;

use App\Modules\Intelligence\Assistance\Services\FictionalExamples;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The generic assistant demo entry point (assistant, explain_report, summarization). */
final class AssistantController
{
    public function __construct(private FictionalExamples $examples) {}

    public function create(Request $request): JsonResponse
    {
        $kind = (string) ($request->route('kind') ?? 'assistant');
        abort_unless(in_array($kind, ['assistant', 'explain_report', 'summarization'], true), 404);

        return $this->examples->create($request, $kind);
    }
}
