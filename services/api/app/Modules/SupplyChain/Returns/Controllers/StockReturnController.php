<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Returns\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Returns\Actions\CreateStockReturn;
use App\Modules\SupplyChain\Returns\Enums\StockReturnStatus;
use App\Modules\SupplyChain\Returns\Models\StockReturn;
use App\Modules\SupplyChain\Returns\Policies\StockReturnPolicy;
use App\Modules\SupplyChain\Returns\Queries\StockReturnQuery;
use App\Modules\SupplyChain\Returns\Requests\StoreStockReturnRequest;
use App\Modules\SupplyChain\Returns\Resources\StockReturnResource;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The stock return records of a workspace: list, read, create and their steps. */
final class StockReturnController
{
    public function __construct(
        private StockReturnQuery $records,
        private StockReturnPolicy $policy,
        private CreateStockReturn $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, StockReturnResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreStockReturnRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add stock return records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), StockReturnPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'stock_return.create', 'stock_return', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** Accept: stock return. */
    public function accept(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), StockReturnStatus::Accepted);
        $this->audit->record($request, 'stock_return.accept', 'stock_return', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Reject: stock return. */
    public function reject(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), StockReturnStatus::Rejected);
        $this->audit->record($request, 'stock_return.reject', 'stock_return', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Complete: stock return. */
    public function complete(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), StockReturnStatus::Completed);
        $this->audit->record($request, 'stock_return.complete', 'stock_return', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): StockReturn
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, StockReturn $record, int $status = 200): JsonResponse
    {
        return response()->json((new StockReturnResource($record))->resolve($request), $status);
    }
}
