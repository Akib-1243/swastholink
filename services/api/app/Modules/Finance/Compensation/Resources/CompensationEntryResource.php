<?php

declare(strict_types=1);

namespace App\Modules\Finance\Compensation\Resources;

use App\Modules\Finance\Compensation\Models\CompensationEntry;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A compensation entry as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin CompensationEntry
 */
final class CompensationEntryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var CompensationEntry $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'membershipId' => $record->membership_id,
            'periodStart' => $record->period_start?->toDateString(),
            'periodEnd' => $record->period_end?->toDateString(),
            'component' => $record->component,
            'amountMinor' => $record->amount_minor,
            'currency' => $record->currency,
            'approvedBy' => $record->approved_by,
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
