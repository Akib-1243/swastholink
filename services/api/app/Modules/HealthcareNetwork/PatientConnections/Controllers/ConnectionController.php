<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\PatientConnections\Controllers;

use App\Modules\HealthcareNetwork\PatientConnections\Actions\AcceptConnection;
use App\Modules\HealthcareNetwork\PatientConnections\Actions\RejectConnection;
use App\Modules\HealthcareNetwork\PatientConnections\Actions\RemoveConnection;
use App\Modules\HealthcareNetwork\PatientConnections\Actions\RequestConnection;
use App\Modules\HealthcareNetwork\PatientConnections\Enums\ConnectionStatus;
use App\Modules\HealthcareNetwork\PatientConnections\Models\Connection;
use App\Modules\HealthcareNetwork\PatientConnections\Queries\ProfessionalConnectionQuery;
use App\Modules\HealthcareNetwork\PatientConnections\Requests\StoreConnectionRequest;
use App\Modules\HealthcareNetwork\PatientConnections\Resources\ConnectionResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class ConnectionController
{
    public function __construct(private ProfessionalConnectionQuery $connections, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'patientId' => ['sometimes', 'nullable', 'uuid'],
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(ConnectionStatus::class)],
        ]);

        return Page::response($request, $this->connections->paginate($request->user(), $filters, Page::size($request)), ConnectionResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    public function store(StoreConnectionRequest $request, RequestConnection $action): JsonResponse
    {
        $connection = $action->handle($request->user(), (string) $request->validated('patientId'),
            $request->validated('professionalId'), $request->validated('workspaceId'));
        $this->audit->record($request, 'connection.request', 'patient_connection', $connection->id, workspaceId: $connection->workspace_id);

        return $this->respond($request, $connection, 201);
    }

    public function accept(Request $request, string $id, AcceptConnection $action): JsonResponse
    {
        $connection = $this->find($request, $id);
        $action->handle($request->user(), $connection);
        $this->audit->record($request, 'connection.accept', 'patient_connection', $id, workspaceId: $connection->workspace_id);

        return $this->respond($request, $connection);
    }

    public function reject(Request $request, string $id, RejectConnection $action): JsonResponse
    {
        $connection = $this->find($request, $id);
        $action->handle($request->user(), $connection);
        $this->audit->record($request, 'connection.reject', 'patient_connection', $id, workspaceId: $connection->workspace_id);

        return $this->respond($request, $connection);
    }

    public function disconnect(Request $request, string $id, RemoveConnection $action): JsonResponse
    {
        $connection = $this->find($request, $id);
        $action->handle($connection);
        $this->audit->record($request, 'connection.end', 'patient_connection', $id, workspaceId: $connection->workspace_id);

        return $this->respond($request, $connection);
    }

    private function find(Request $request, string $id): Connection
    {
        return $this->connections->visibleTo($request->user())->findOrFail($id);
    }

    private function respond(Request $request, Connection $connection, int $status = 200): JsonResponse
    {
        return response()->json((new ConnectionResource($connection))->resolve($request), $status);
    }
}
