<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ExternalSystems\Controllers;

use App\Modules\Interoperability\ExternalSystems\Actions\DisableIntegration;
use App\Modules\Interoperability\ExternalSystems\Actions\RegisterIntegration;
use App\Modules\Interoperability\ExternalSystems\Models\ExternalSystem;
use App\Modules\Interoperability\ExternalSystems\Requests\StoreIntegrationRequest;
use App\Modules\Interoperability\ExternalSystems\Resources\IntegrationResource;
use App\Modules\Interoperability\ExternalSystems\Services\IntegrationService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class IntegrationController
{
    public function __construct(private IntegrationService $systems, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate(['workspaceId' => ['sometimes', 'nullable', 'uuid']]);
        $page = $this->systems->managedBy($request->user())
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->orderBy('name')->orderBy('id')->paginate(Page::size($request));

        return Page::response($request, $page, IntegrationResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    public function store(StoreIntegrationRequest $request, RegisterIntegration $action): JsonResponse
    {
        /** @var array{workspaceId: string, name: string, systemKey: string, adapterType: string} $data */
        $data = $request->validated();
        $system = $action->handle($data);
        $this->audit->record($request, 'integration.system.create', 'external_system', $system->id, workspaceId: $system->workspace_id);

        return $this->respond($request, $system, 201);
    }

    public function update(StoreIntegrationRequest $request, string $id): JsonResponse
    {
        $system = $this->find($request, $id);
        $system->changeAtVersion($request->integer('version'), $request->safe()->only('name'));
        /** @var list<array{externalPatientKey: string, patientId: string|null}> $mappings */
        $mappings = $request->validated('patientMappings') ?? [];
        if ($mappings !== []) {
            $this->systems->mapPatients($system, $mappings);
        }
        $this->audit->record($request, 'integration.system.update', 'external_system', $id, workspaceId: $system->workspace_id);

        return $this->respond($request, $system);
    }

    public function disable(Request $request, string $id, DisableIntegration $action): JsonResponse
    {
        $system = $this->find($request, $id);
        $action->handle($system);
        $this->audit->record($request, 'integration.system.disable', 'external_system', $id, workspaceId: $system->workspace_id);

        return $this->respond($request, $system);
    }

    private function find(Request $request, string $id): ExternalSystem
    {
        return $this->systems->managedBy($request->user())->findOrFail($id);
    }

    private function respond(Request $request, ExternalSystem $system, int $status = 200): JsonResponse
    {
        return response()->json((new IntegrationResource($system->load('patientMappings')))->resolve($request), $status);
    }
}
