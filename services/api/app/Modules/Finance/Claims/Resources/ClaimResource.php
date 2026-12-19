<?php

declare(strict_types=1);

namespace App\Modules\Finance\Claims\Resources;

use App\Modules\Finance\Claims\Models\Claim;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A claim as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin Claim
 */
final class ClaimResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Claim $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'coverageId' => $record->coverage_id,
            'invoiceId' => $record->invoice_id,
            'claimNumber' => $record->claim_number,
            'currency' => $record->currency,
            'claimedMinor' => $record->claimed_minor,
            'approvedMinor' => $record->approved_minor,
            'submittedAt' => $record->submitted_at?->toIso8601ZuluString(),
            'decidedAt' => $record->decided_at?->toIso8601ZuluString(),
            'decidedBy' => $record->decided_by,
            'status' => $record->status->value,
            'rejectionCode' => $record->rejection_code,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
