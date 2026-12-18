<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AIFeedback\Controllers;

use App\Modules\Intelligence\Assistance\Services\FictionalExamples;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AiFeedbackController
{
    public function __construct(private FictionalExamples $examples) {}

    public function index(Request $request): JsonResponse
    {
        return $this->examples->index($request, 'feedback');
    }

    public function show(Request $request): JsonResponse
    {
        return $this->examples->show($request, 'feedback');
    }

    public function store(Request $request): JsonResponse
    {
        return $this->examples->feedback($request);
    }
}
