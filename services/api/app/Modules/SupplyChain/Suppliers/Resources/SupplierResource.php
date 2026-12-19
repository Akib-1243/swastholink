<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Suppliers\Resources;

use App\Modules\SupplyChain\Suppliers\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A supplier as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin Supplier
 */
final class SupplierResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Supplier $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'organizationId' => $record->organization_id,
            'name' => $record->name,
            'supplierCode' => $record->supplier_code,
            'phoneE164' => $record->phone_e164,
            'email' => $record->email,
            'licenseNumber' => $record->license_number,
            'licenseExpiresOn' => $record->license_expires_on?->toDateString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
