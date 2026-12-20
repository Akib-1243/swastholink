<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Pages\Resources;

use App\Modules\ContentManagement\Pages\Models\JobOpening;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** An open job as a visitor sees it. */
final class PublicJobOpeningResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var JobOpening $job */
        $job = $this->resource;

        return [
            'slug' => $job->slug,
            'title' => $job->title,
            'location' => $job->location,
            'body' => $job->body,
            'closesOn' => $job->closes_on?->toDateString(),
        ];
    }
}
