<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Recalls\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Recalls\Actions\CreateProductRecall;
use App\Modules\SupplyChain\Recalls\Enums\ProductRecallStatus;
use App\Modules\SupplyChain\Recalls\Models\ProductRecall;
use App\Modules\SupplyChain\Recalls\Policies\ProductRecallPolicy;
use App\Modules\SupplyChain\Recalls\Queries\ProductRecallQuery;
use App\Modules\SupplyChain\Recalls\Requests\StoreProductRecallRequest;
use App\Modules\SupplyChain\Recalls\Resources\ProductRecallResource;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The product recall records of a workspace: list, read, create and their steps. */
final class ProductRecallController
{
    public function __construct(
        private ProductRecallQuery $records,
        private ProductRecallPolicy $policy,
        private CreateProductRecall $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, ProductRecallResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreProductRecallRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add product recall records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), ProductRecallPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'product_recall.create', 'product_recall', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** Close: product recall. */
    public function close(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ProductRecallStatus::Closed, fn (): array => ['closed_at' => now()]);
        $this->audit->record($request, 'product_recall.close', 'product_recall', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): ProductRecall
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, ProductRecall $record, int $status = 200): JsonResponse
    {
        return response()->json((new ProductRecallResource($record))->resolve($request), $status);
    }
}
