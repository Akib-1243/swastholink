<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Controllers;

use App\Modules\Intelligence\Assistance\Services\FictionalExamples;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class FictionalAssistantController
{
    public function __construct(private FictionalExamples $examples) {}

    public function create(Request $request): JsonResponse
    {
        return $this->examples->create($request, $request->route('kind'));
    }
}
