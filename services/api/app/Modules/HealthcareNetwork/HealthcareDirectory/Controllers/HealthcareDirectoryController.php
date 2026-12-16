<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareDirectory\Controllers;

use App\Modules\HealthcareNetwork\HealthcareDirectory\Queries\HealthcareDirectoryQuery;
use App\Modules\HealthcareNetwork\HealthcareDirectory\Resources\HealthcareDirectoryResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class HealthcareDirectoryController
{
    public function __construct(private HealthcareDirectoryQuery $directory) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'kind' => ['sometimes', 'nullable', Rule::in(HealthcareDirectoryQuery::KINDS)],
            'type' => ['sometimes', 'nullable', 'string', 'max:64'],
        ]);

        return Page::response($request, $this->directory->paginate($filters, Page::size($request)), HealthcareDirectoryResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return response()->json((new HealthcareDirectoryResource($this->directory->find($id)))->resolve($request));
    }
}
