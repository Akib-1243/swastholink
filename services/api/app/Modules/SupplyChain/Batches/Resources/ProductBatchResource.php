<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Batches\Resources;

use App\Modules\SupplyChain\Batches\Models\ProductBatch;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class ProductBatchResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ProductBatch $batch */
        $batch = $this->resource;

        return [
            'id' => $batch->id,
            'productId' => $batch->product_id,
            'productName' => $batch->product->name,
            'lotNumber' => $batch->lot_number,
            'manufacturer' => $batch->manufacturer,
            'manufacturedOn' => $batch->manufactured_on?->toDateString(),
            'expiresOn' => $batch->expires_on?->toDateString(),
            'isExpired' => $batch->expiredOn(now()),
            'status' => $batch->status->value,
            'version' => $batch->version,
        ];
    }
}
