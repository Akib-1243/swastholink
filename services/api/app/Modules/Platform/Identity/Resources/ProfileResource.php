<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Resources;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
final class ProfileResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var User $user */
        $user = $this->resource;

        return [
            'id' => (string) $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'emailVerified' => $user->hasVerifiedEmail(),
            'status' => $user->status,
            'createdAt' => $user->created_at?->toIso8601ZuluString(),
            'updatedAt' => $user->updated_at?->toIso8601ZuluString(),
        ];
    }
}
