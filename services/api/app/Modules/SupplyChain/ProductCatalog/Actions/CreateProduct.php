<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\ProductCatalog\Actions;

use App\Modules\SupplyChain\ProductCatalog\Enums\ProductCategory;
use App\Modules\SupplyChain\ProductCatalog\Models\Product;
use App\Modules\SupplyChain\ProductCatalog\Requests\StoreProductRequest;
use Illuminate\Validation\ValidationException;

final class CreateProduct
{
    public function handle(StoreProductRequest $request): Product
    {
        $product = new Product($request->attributesToSave());
        if ($product->category === ProductCategory::Medicine && ! $request->has('requiresBatch')) {
            $product->requires_batch = true;
        }
        self::check($product);
        $product->save();

        return $product;
    }

    /** Medicine is always followed by its lot, and only medicine is in the medicine list. */
    public static function check(Product $product): void
    {
        if ($product->category === ProductCategory::Medicine && ! $product->requires_batch) {
            throw ValidationException::withMessages(['requiresBatch' => ['Medicine is always kept by batch.']]);
        }
        if ($product->category !== ProductCategory::Medicine && $product->medication_id !== null) {
            throw ValidationException::withMessages(['medicationId' => ['Only a product of the category medicine can name a medicine.']]);
        }
    }
}
