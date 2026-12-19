<?php

declare(strict_types=1);

namespace App\Modules\Finance\ServicePricing\Resources;

use App\Modules\Finance\ServicePricing\Models\ServicePrice;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A service price as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin ServicePrice
 */
final class ServicePriceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ServicePrice $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'serviceOfferingId' => $record->service_offering_id,
            'testOfferingId' => $record->test_offering_id,
            'packageId' => $record->package_id,
            'amountMinor' => $record->amount_minor,
            'currency' => $record->currency,
            'effectiveFrom' => $record->effective_from?->toIso8601ZuluString(),
            'effectiveUntil' => $record->effective_until?->toIso8601ZuluString(),
            'createdBy' => $record->created_by,
            'productId' => $record->product_id,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
