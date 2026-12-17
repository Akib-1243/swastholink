<?php

declare(strict_types=1);

namespace App\Modules\Governance\Disputes\Resources;

use App\Modules\Governance\Disputes\Models\Dispute;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Dispute
 */
final class DisputeResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Dispute $dispute */
        $dispute = $this->resource;

        return [
            'id' => $dispute->id,
            'version' => $dispute->version,
            'workspaceId' => $dispute->workspace_id,
            'complaintId' => $dispute->complaint_id,
            'invoiceId' => $dispute->invoice_id,
            'paymentId' => $dispute->payment_id,
            'details' => $dispute->details,
            'resolution' => $dispute->resolution,
            'decidedBy' => $dispute->decided_by,
            'decidedAt' => $dispute->decided_at?->toIso8601ZuluString(),
            'status' => $dispute->status->value,
            'createdAt' => $dispute->created_at?->toIso8601ZuluString(),
        ];
    }
}
