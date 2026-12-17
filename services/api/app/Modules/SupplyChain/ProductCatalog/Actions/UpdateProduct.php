<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\ProductCatalog\Actions;

use App\Modules\SupplyChain\ProductCatalog\Models\Product;
use App\Modules\SupplyChain\ProductCatalog\Requests\UpdateProductRequest;

/** Call inside a transaction. */
final class UpdateProduct
{
    /** What the amounts in stock mean. */
    private const array FIXED = ['unit', 'category', 'medication_id'];

    public function handle(UpdateProductRequest $request, Product $product): void
    {
        Product::query()->lockForUpdate()->findOrFail($product->id);
        $product->refresh();
        $changes = $request->attributesToSave();
        $next = (clone $product)->fill($changes);
        CreateProduct::check($next);
        abort_if($next->isDirty(self::FIXED) && $product->batches()->exists(), 409,
            'The unit, the category and the medicine cannot change once the product has a batch. Retire it and add another.');
        $product->changeAtVersion($request->integer('version'), $changes);
    }
}
