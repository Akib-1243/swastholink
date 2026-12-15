<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ConnectionManagement\Controllers;

use App\Modules\Interoperability\ConnectionManagement\Actions\ActivateConnection;
use App\Modules\Interoperability\ConnectionManagement\Actions\RevokeConnection;
use App\Modules\Interoperability\ConnectionManagement\Enums\ConnectionState;
use App\Modules\Interoperability\ConnectionManagement\Models\IntegrationConnection;
use App\Modules\Interoperability\ConnectionManagement\Policies\IntegrationConnectionPolicy;
use App\Modules\Interoperability\ConnectionManagement\Requests\StoreConnectionRequest;
use App\Modules\Interoperability\ConnectionManagement\Resources\IntegrationConnectionResource;
use App\Modules\Interoperability\ExternalSystems\Enums\IntegrationStatus;
use App\Modules\Interoperability\ExternalSystems\Models\ExternalSystem;
use App\Modules\Interoperability\ExternalSystems\Services\IntegrationService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class IntegrationConnectionController
{
    public function __construct(private IntegrationConnectionPolicy $policy, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'externalSystemId' => ['sometimes', 'nullable', 'uuid'],
        ]);
        $page = $this->policy->managedBy($request->user())
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['externalSystemId'] ?? null, fn ($q, $id) => $q->where('external_system_id', $id))
            ->orderByDesc('created_at')->orderBy('id')->paginate(Page::size($request));

        return Page::response($request, $page, IntegrationConnectionResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    public function store(StoreConnectionRequest $request, IntegrationService $systems): JsonResponse
    {
        $system = $systems->managedBy($request->user())->findOrFail($request->validated('externalSystemId'));
        ExternalSystem::query()->whereKey($system->id)->lockForUpdate()->sole();
        abort_if($system->refresh()->status === IntegrationStatus::Disabled, 409, 'This system is disabled.');
        abort_if($system->connections()->open()->exists(), 409, 'This system already has a connection. Revoke it first.');

        $connection = IntegrationConnection::query()->create(['external_system_id' => $system->id, 'workspace_id' => $system->workspace_id,
            'status' => ConnectionState::Pending, 'allowed_direction' => $request->validated('allowedDirection')]);
        $this->audit->record($request, 'integration.connection.create', 'system_connection', $connection->id, workspaceId: $connection->workspace_id);

        return $this->respond($request, $connection, 201);
    }

    public function activate(Request $request, string $id, ActivateConnection $action): JsonResponse
    {
        $connection = $this->find($request, $id);
        $secret = $action->handle($connection);
        $this->audit->record($request, 'integration.connection.activate', 'system_connection', $id, workspaceId: $connection->workspace_id);

        return $this->respond($request, $connection, 200, ['credential' => $secret]);
    }

    public function revoke(Request $request, string $id, RevokeConnection $action): JsonResponse
    {
        $connection = $this->find($request, $id);
        $action->handle($connection);
        $this->audit->record($request, 'integration.connection.revoke', 'system_connection', $id, workspaceId: $connection->workspace_id);

        return $this->respond($request, $connection);
    }

    private function find(Request $request, string $id): IntegrationConnection
    {
        return $this->policy->managedBy($request->user())->findOrFail($id);
    }

    /**
     * @param  array<string, string>  $extra
     */
    private function respond(Request $request, IntegrationConnection $connection, int $status = 200, array $extra = []): JsonResponse
    {
        return response()->json([...(new IntegrationConnectionResource($connection))->resolve($request), ...$extra], $status);
    }
}
