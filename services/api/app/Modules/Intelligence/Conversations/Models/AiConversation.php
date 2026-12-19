<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Conversations\Models;

use App\Modules\Intelligence\Conversations\Enums\AiConversationStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A conversation a person is having with the assistant.
 *
 * The messages are encrypted before they are stored, because a conversation
 * may talk about a patient's care.
 *
 * @property string $id
 * @property string $owner_id
 * @property string|null $patient_id
 * @property string|null $workspace_id
 * @property string|null $title
 * @property AiConversationStatus $status
 * @property \Illuminate\Support\Carbon $expires_at
 * @property int $version
 */
final class AiConversation extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['owner_id', 'patient_id', 'workspace_id', 'title', 'status', 'expires_at'];

    protected $attributes = ['status' => 'active', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'expires_at' => 'immutable_datetime',
            'status' => AiConversationStatus::class,
        ];
    }

    /**
     * @return HasMany<AiMessage, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(AiMessage::class, 'conversation_id');
    }
}
