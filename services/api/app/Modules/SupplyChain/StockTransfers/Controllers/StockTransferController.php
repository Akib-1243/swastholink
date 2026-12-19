<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\StockTransfers\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\StockTransfers\Actions\CreateStockTransfer;
use App\Modules\SupplyChain\StockTransfers\Enums\StockTransferStatus;
use App\Modules\SupplyChain\StockTransfers\Models\StockTransfer;
use App\Modules\SupplyChain\StockTransfers\Policies\StockTransferPolicy;
use App\Modules\SupplyChain\StockTransfers\Queries\StockTransferQuery;
use App\Modules\SupplyChain\StockTransfers\Requests\StoreStockTransferRequest;
use App\Modules\SupplyChain\StockTransfers\Resources\StockTransferResource;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The stock transfer records of a workspace: list, read, create and their steps. */
final class StockTransferController
{
    public function __construct(
        private StockTransferQuery $records,
        private StockTransferPolicy $policy,
        private CreateStockTransfer $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, StockTransferResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreStockTransferRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add stock transfer records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), StockTransferPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'stock_transfer.create', 'stock_transfer', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** Send: stock transfer. */
    public function send(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), StockTransferStatus::Sent, fn (): array => ['sent_at' => now()]);
        $this->audit->record($request, 'stock_transfer.send', 'stock_transfer', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Receive: stock transfer. */
    public function receive(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), StockTransferStatus::Received, fn (): array => ['received_at' => now(), 'received_by' => $actor->id]);
        $this->audit->record($request, 'stock_transfer.receive', 'stock_transfer', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Cancel: stock transfer. */
    public function cancel(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), StockTransferStatus::Cancelled);
        $this->audit->record($request, 'stock_transfer.cancel', 'stock_transfer', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): StockTransfer
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, StockTransfer $record, int $status = 200): JsonResponse
    {
        return response()->json((new StockTransferResource($record))->resolve($request), $status);
    }
}
