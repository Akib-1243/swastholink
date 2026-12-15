<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\TestCatalog\Controllers;

use App\Modules\Diagnostics\TestCatalog\Models\DiagnosticTest;
use App\Modules\Diagnostics\TestCatalog\Policies\DiagnosticTestPolicy;
use App\Modules\Diagnostics\TestCatalog\Requests\SaveDiagnosticTestRequest;
use App\Modules\Diagnostics\TestCatalog\Resources\DiagnosticTestResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Catalog\CatalogList;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class DiagnosticTestController
{
    public function __construct(private DiagnosticTestPolicy $policy, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $page = CatalogList::page($request, DiagnosticTest::query(), $this->policy->manage($request->user()));

        return Page::response($request, $page, DiagnosticTestResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $test = CatalogList::find(DiagnosticTest::query(), $id, $this->policy->manage($request->user()));

        return response()->json((new DiagnosticTestResource($test))->resolve($request));
    }

    public function store(SaveDiagnosticTestRequest $request): JsonResponse
    {
        $test = DiagnosticTest::query()->create($request->attributesToSave());
        $this->audit->record($request, 'diagnostic_test.create', 'diagnostic_test', $test->id);

        return response()->json((new DiagnosticTestResource($test))->resolve($request), 201);
    }

    public function update(SaveDiagnosticTestRequest $request, string $id): JsonResponse
    {
        $test = DiagnosticTest::query()->findOrFail($id);
        $test->changeAtVersion($request->integer('version'), $request->attributesToSave());
        $this->audit->record($request, 'diagnostic_test.update', 'diagnostic_test', $test->id);

        return response()->json((new DiagnosticTestResource($test))->resolve($request));
    }
}
