<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\DocumentManagement\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class DocumentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'title' => $this->resource->title,
            'content_type' => $this->resource->content_type,
            'size_bytes' => (int) $this->resource->size_bytes,
            'created_at' => $this->resource->created_at->toISOString(),
            'scan_status' => $this->resource->scan_status,
            'status' => $this->resource->status,
            'version' => $this->resource->version,
        ];
    }
}
