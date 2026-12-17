<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\ProductCatalog\Resources;

use App\Modules\SupplyChain\ProductCatalog\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class ProductResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Product $product */
        $product = $this->resource;

        return [
            'id' => $product->id,
            'workspaceId' => $product->workspace_id,
            'medicationId' => $product->medication_id,
            'code' => $product->code,
            'name' => $product->name,
            'category' => $product->category->value,
            'unit' => $product->unit,
            'requiresBatch' => $product->requires_batch,
            'requiresColdChain' => $product->requires_cold_chain,
            'status' => $product->status->value,
            'version' => $product->version,
        ];
    }
}
