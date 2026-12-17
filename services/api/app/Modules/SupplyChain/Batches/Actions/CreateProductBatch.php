<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Batches\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Batches\Models\ProductBatch;
use App\Modules\SupplyChain\Batches\Policies\ProductBatchPolicy;
use App\Modules\SupplyChain\Batches\Requests\StoreProductBatchRequest;
use App\Modules\SupplyChain\ProductCatalog\Enums\ProductCategory;
use App\Modules\SupplyChain\ProductCatalog\Enums\ProductStatus;
use App\Modules\SupplyChain\ProductCatalog\Queries\ProductQuery;
use Illuminate\Validation\ValidationException;

/** Call inside a transaction. */
final class CreateProductBatch
{
    public function __construct(private ProductQuery $products, private ProductBatchPolicy $policy) {}

    public function handle(StoreProductBatchRequest $request, User $user): ProductBatch
    {
        $product = $this->products->visibleTo($user)->lockForUpdate()->find($request->validated('productId'));
        if ($product === null || $product->status === ProductStatus::Retired) {
            throw ValidationException::withMessages(['productId' => ['This product was not found, or it is retired.']]);
        }
        abort_unless($this->policy->create($user, $product), 403, 'Only a verified professional can add a batch.');
        $expiresOn = $request->validated('expiresOn');
        if ($product->category === ProductCategory::Medicine && $expiresOn === null) {
            throw ValidationException::withMessages(['expiresOn' => ['Medicine needs an expiry date.']]);
        }

        $values = ['product_id' => $product->id, 'lot_number' => $request->validated('lotNumber'), 'manufacturer' => $request->validated('manufacturer')];
        if (ProductBatch::query()->where($values)->exists()) {
            throw ValidationException::withMessages(['lotNumber' => ['This batch is already on the list.']]);
        }

        return ProductBatch::query()->create([...$values, 'manufactured_on' => $request->validated('manufacturedOn'), 'expires_on' => $expiresOn]);
    }
}
