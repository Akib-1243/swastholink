<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Resources;

use App\Modules\Platform\Identity\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Person
 */
final class PersonResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Person $person */
        $person = $this->resource;

        return [...(new AccountResource($person))->toArray($request), 'createdAt' => $person->created_at?->toIso8601ZuluString()];
    }
}
