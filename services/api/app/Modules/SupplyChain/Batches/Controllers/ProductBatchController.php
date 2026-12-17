<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Batches\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Batches\Actions\CreateProductBatch;
use App\Modules\SupplyChain\Batches\Enums\BatchStatus;
use App\Modules\SupplyChain\Batches\Models\ProductBatch;
use App\Modules\SupplyChain\Batches\Policies\ProductBatchPolicy;
use App\Modules\SupplyChain\Batches\Queries\ProductBatchQuery;
use App\Modules\SupplyChain\Batches\Requests\StoreProductBatchRequest;
use App\Modules\SupplyChain\Batches\Resources\ProductBatchResource;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class ProductBatchController
{
    public function __construct(private ProductBatchQuery $batches, private ProductBatchPolicy $policy, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'productId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(BatchStatus::class)],
            'expiresBefore' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'search' => ['sometimes', 'nullable', 'string', 'max:64'],
        ]);

        return Page::response($request, $this->batches->paginate($this->user($request), $filters, Page::size($request)), ProductBatchResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    public function store(StoreProductBatchRequest $request, CreateProductBatch $create): JsonResponse
    {
        $batch = $create->handle($request, $this->user($request));
        $this->audit->record($request, 'product_batch.create', 'product_batch', $batch->id, workspaceId: $batch->product->workspace_id);

        return $this->respond($request, $batch, 201);
    }

    /** Nobody may dispense it or receive more of it until it is released. */
    public function quarantine(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $batch = $this->changeable($request, $id);
        $batch->step($request->integer('version'), BatchStatus::Quarantine);
        $this->audit->record($request, 'product_batch.quarantine', 'product_batch', $batch->id, workspaceId: $batch->product->workspace_id);

        return $this->respond($request, $batch);
    }

    public function release(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $batch = $this->changeable($request, $id);
        $batch->step($request->integer('version'), BatchStatus::Available, function () use ($batch): array {
            abort_if($batch->expiredOn(now()), 409, 'This batch is past its expiry date.');

            return [];
        });
        $this->audit->record($request, 'product_batch.release', 'product_batch', $batch->id, workspaceId: $batch->product->workspace_id);

        return $this->respond($request, $batch);
    }

    private function find(Request $request, string $id): ProductBatch
    {
        return $this->batches->visibleTo($this->user($request))->findOrFail($id);
    }

    private function changeable(Request $request, string $id): ProductBatch
    {
        $batch = $this->find($request, $id);
        abort_unless($this->policy->change($this->user($request), $batch), 403);

        return $batch;
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, ProductBatch $record, int $status = 200): JsonResponse
    {
        return response()->json((new ProductBatchResource($record))->resolve($request), $status);
    }
}
