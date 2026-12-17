<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\ProductCatalog\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\ProductCatalog\Actions\CreateProduct;
use App\Modules\SupplyChain\ProductCatalog\Actions\UpdateProduct;
use App\Modules\SupplyChain\ProductCatalog\Enums\ProductCategory;
use App\Modules\SupplyChain\ProductCatalog\Enums\ProductStatus;
use App\Modules\SupplyChain\ProductCatalog\Models\Product;
use App\Modules\SupplyChain\ProductCatalog\Policies\ProductPolicy;
use App\Modules\SupplyChain\ProductCatalog\Queries\ProductQuery;
use App\Modules\SupplyChain\ProductCatalog\Requests\StoreProductRequest;
use App\Modules\SupplyChain\ProductCatalog\Requests\UpdateProductRequest;
use App\Modules\SupplyChain\ProductCatalog\Resources\ProductResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class ProductController
{
    public function __construct(private ProductQuery $products, private ProductPolicy $policy, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'medicationId' => ['sometimes', 'nullable', 'uuid'],
            'category' => ['sometimes', 'nullable', Rule::enum(ProductCategory::class)],
            'status' => ['sometimes', 'nullable', Rule::enum(ProductStatus::class)],
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
        ]);

        return Page::response($request, $this->products->paginate($this->user($request), $filters, Page::size($request)), ProductResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->products->visibleTo($this->user($request))->findOrFail($id));
    }

    public function store(StoreProductRequest $request, CreateProduct $create): JsonResponse
    {
        $product = $create->handle($request);
        $this->audit->record($request, 'product.create', 'product', $product->id, workspaceId: $product->workspace_id);

        return $this->respond($request, $product, 201);
    }

    public function update(UpdateProductRequest $request, string $id, UpdateProduct $update): JsonResponse
    {
        $product = $this->products->visibleTo($this->user($request))->findOrFail($id);
        abort_unless($this->policy->manage($this->user($request), $product->workspace_id), 403);
        $update->handle($request, $product);
        $this->audit->record($request, 'product.update', 'product', $product->id, workspaceId: $product->workspace_id);

        return $this->respond($request, $product);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Product $record, int $status = 200): JsonResponse
    {
        return response()->json((new ProductResource($record))->resolve($request), $status);
    }
}
