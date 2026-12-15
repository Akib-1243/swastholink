<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\DataExchange\Controllers;

use App\Modules\Interoperability\ConnectionManagement\Services\IntegrationCredentialService;
use App\Modules\Interoperability\DataExchange\Enums\ExchangeStatus;
use App\Modules\Interoperability\DataExchange\Models\Exchange;
use App\Modules\Interoperability\DataExchange\Queries\ExchangeQuery;
use App\Modules\Interoperability\DataExchange\Resources\ExchangeResource;
use App\Modules\Interoperability\Synchronization\Services\SynchronizationService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** What the people who manage a workspace see of its imports. */
final class ExchangeController
{
    public function __construct(private ExchangeQuery $exchanges, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'connectionId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(ExchangeStatus::class)],
        ]);
        $page = $this->exchanges->managedBy($request->user())
            ->when($filters['connectionId'] ?? null, fn ($q, $id) => $q->where('connection_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('received_at')->orderBy('id')->paginate(Page::size($request));

        return Page::response($request, $page, ExchangeResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    /** Tries the stored bundle again, after the mapping was fixed or the patient gave consent. */
    public function retry(Request $request, string $id, SynchronizationService $runs, IntegrationCredentialService $credentials): JsonResponse
    {
        $exchange = $this->find($request, $id);
        abort_unless($exchange->isRetryable(), 409, 'This exchange cannot be tried again. Send a new bundle.');
        abort_unless($exchange->connection !== null && $credentials->works($exchange->connection), 409, 'This connection is not active.');

        $runs->run($request, $exchange->connection, [$exchange]);
        $this->audit->record($request, 'exchange.retry', 'exchange', $id, workspaceId: $exchange->connection->workspace_id);

        return $this->respond($request, $exchange->refresh());
    }

    private function find(Request $request, string $id): Exchange
    {
        return $this->exchanges->managedBy($request->user())->findOrFail($id);
    }

    private function respond(Request $request, Exchange $exchange): JsonResponse
    {
        return response()->json((new ExchangeResource($exchange->load('outcomes')))->resolve($request));
    }
}
