<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthTimeline\Resources;

use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\PatientRecords\Resources\PatientRecordResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * One record of any kind with its content: the same shape in the profile, timeline, passport and shares.
 *
 * @mixin PatientRecord
 */
final class HealthRecordResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var PatientRecord $record */
        $record = $this->resource;

        return ['record' => (new PatientRecordResource($record))->resolve($request), 'content' => $record->content];
    }
}
