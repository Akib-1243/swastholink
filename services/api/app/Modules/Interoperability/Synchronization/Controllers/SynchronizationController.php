<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\Synchronization\Controllers;

use App\Modules\Interoperability\ConnectionManagement\Services\IntegrationCredentialService;
use App\Modules\Interoperability\DataExchange\Models\Exchange;
use App\Modules\Interoperability\Synchronization\Enums\SynchronizationStatus;
use App\Modules\Interoperability\Synchronization\Policies\SynchronizationPolicy;
use App\Modules\Interoperability\Synchronization\Resources\SynchronizationResource;
use App\Modules\Interoperability\Synchronization\Services\SynchronizationService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class SynchronizationController
{
    public function __construct(private SynchronizationPolicy $policy) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate(['connectionId' => ['sometimes', 'nullable', 'uuid']]);
        $page = $this->policy->managedBy($request->user())
            ->when($filters['connectionId'] ?? null, fn ($q, $id) => $q->where('connection_id', $id))
            ->orderByDesc('started_at')->orderByDesc('id')->paginate(Page::size($request));

        return Page::response($request, $page, SynchronizationResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return response()->json((new SynchronizationResource($this->policy->managedBy($request->user())->findOrFail($id)))->resolve($request));
    }

    /** Starts a new run over every exchange of this connection that still waits, at most 50. */
    public function retry(Request $request, string $id, SynchronizationService $runs, IntegrationCredentialService $credentials, AuditService $audit): JsonResponse
    {
        $failed = $this->policy->managedBy($request->user())->with('connection.system')->findOrFail($id);
        abort_unless($failed->status === SynchronizationStatus::Failed, 409, 'Only a failed run can be tried again.');
        abort_unless($failed->connection !== null && $credentials->works($failed->connection), 409, 'This connection is not active.');
        $waiting = Exchange::query()->retryable()->where('connection_id', $failed->connection_id)->orderBy('received_at')->orderBy('id')->limit(50)->get();
        abort_if($waiting->isEmpty(), 409, 'No exchange of this connection can be tried again.');

        $run = $runs->run($request, $failed->connection, $waiting);
        $audit->record($request, 'synchronization.retry', 'system_connection', $failed->connection_id, workspaceId: $failed->connection->workspace_id);

        return response()->json((new SynchronizationResource($run))->resolve($request), 201);
    }
}
