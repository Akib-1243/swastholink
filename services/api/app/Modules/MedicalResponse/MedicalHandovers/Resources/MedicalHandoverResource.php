<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalHandovers\Resources;

use App\Modules\MedicalResponse\MedicalHandovers\Models\MedicalHandover;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A medical handover as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin MedicalHandover
 */
final class MedicalHandoverResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var MedicalHandover $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'transferId' => $record->transfer_id,
            'responseId' => $record->response_id,
            'handedBy' => $record->handed_by,
            'receivingUserId' => $record->receiving_user_id,
            'summaryRecordId' => $record->summary_record_id,
            'documentId' => $record->document_id,
            'offeredAt' => $record->offered_at?->toIso8601ZuluString(),
            'acceptedAt' => $record->accepted_at?->toIso8601ZuluString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
