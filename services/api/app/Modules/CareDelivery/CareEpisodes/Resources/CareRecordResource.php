<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Resources;

use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

abstract class CareRecordResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    abstract protected function content(): array;

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var CareRecord $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            ...$this->content(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at?->toIso8601ZuluString(),
        ];
    }
}
