<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AIUsage\Controllers;

use App\Modules\Intelligence\Assistance\Services\FictionalExamples;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AiUsageEventController
{
    public function __construct(private FictionalExamples $examples) {}

    public function index(Request $request): JsonResponse
    {
        return $this->examples->index($request, 'usage');
    }

    public function show(Request $request): JsonResponse
    {
        return $this->examples->show($request, 'usage');
    }
}
