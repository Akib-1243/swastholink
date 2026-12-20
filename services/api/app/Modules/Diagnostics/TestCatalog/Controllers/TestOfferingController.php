<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\TestCatalog\Controllers;

use App\Modules\Diagnostics\TestCatalog\Models\TestOffering;
use App\Modules\Diagnostics\TestCatalog\Queries\TestOfferingQuery;
use App\Modules\Diagnostics\TestCatalog\Requests\SaveTestOfferingRequest;
use App\Modules\Diagnostics\TestCatalog\Resources\TestOfferingResource;
use App\Modules\Diagnostics\TestCatalog\Services\TestOfferingService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Tests a provider offers, with place, turnaround, preparation, home collection and price. */
final class TestOfferingController
{
    public function __construct(
        private TestOfferingQuery $offerings,
        private TestOfferingService $service,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'testId' => ['sometimes', 'nullable', 'uuid'],
            'publicationStatus' => ['sometimes', 'nullable', 'in:draft,published,suspended'],
        ]);

        return Page::response($request, $this->offerings->paginate($request->user(), $filters, Page::size($request)), TestOfferingResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->offering($request, $id);
    }

    public function store(SaveTestOfferingRequest $request): JsonResponse
    {
        $workspaceId = (string) $request->validated('workspaceId');
        $offering = $this->service->create($request->user(), $workspaceId, $request->safe()->except('workspaceId'));
        $this->audit->record($request, 'test_offering.create', 'test_offering', $offering->id, workspaceId: $workspaceId);

        return $this->offering($request, $offering->id, 201);
    }

    public function update(SaveTestOfferingRequest $request, string $id): JsonResponse
    {
        $offering = TestOffering::query()->whereKey($id)->sole();
        $this->service->update($request->user(), $offering, $request->integer('version'), $request->safe()->except('version'));
        $this->audit->record($request, 'test_offering.update', 'test_offering', $offering->id, workspaceId: $offering->workspace_id);

        return $this->offering($request, $id);
    }

    private function offering(Request $request, string $id, int $status = 200): JsonResponse
    {
        $offering = $this->offerings->visibleTo($request->user())->findOrFail($id);

        return response()->json((new TestOfferingResource($offering))->resolve($request), $status);
    }
}
