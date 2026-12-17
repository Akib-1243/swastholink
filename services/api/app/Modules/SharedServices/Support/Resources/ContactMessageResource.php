<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Resources;

use App\Modules\SharedServices\Support\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class ContactMessageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ContactMessage $message */
        $message = $this->resource;

        return [
            'id' => $message->id,
            'name' => $message->name,
            'email' => $message->email,
            'topic' => $message->topic->value,
            'body' => $message->body,
            'status' => $message->status->value,
            'version' => $message->version,
            'createdAt' => $message->created_at?->toIso8601ZuluString(),
        ];
    }
}
