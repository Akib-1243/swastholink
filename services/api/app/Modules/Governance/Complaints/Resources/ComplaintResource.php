<?php

declare(strict_types=1);

namespace App\Modules\Governance\Complaints\Resources;

use App\Modules\Governance\Complaints\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Complaint
 */
final class ComplaintResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Complaint $complaint */
        $complaint = $this->resource;

        return [
            'id' => $complaint->id,
            'version' => $complaint->version,
            'workspaceId' => $complaint->workspace_id,
            'complaintNumber' => $complaint->complaint_number,
            'category' => $complaint->category,
            'body' => $complaint->body_encrypted,
            'patientId' => $complaint->patient_id,
            'assignedTo' => $complaint->assigned_to,
            'answeredAt' => $complaint->answered_at?->toIso8601ZuluString(),
            'status' => $complaint->status->value,
            'createdAt' => $complaint->created_at?->toIso8601ZuluString(),
        ];
    }
}
