<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Conversations\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One turn of a conversation.
 *
 * The body is encrypted before it is stored, because a conversation may talk
 * about a patient's care.
 *
 * @property string $id
 * @property string $conversation_id
 * @property int $position
 * @property string|null $ai_request_id
 * @property string $role
 * @property string $body_encrypted Encrypted before it is stored.
 */
final class AiMessage extends Model
{
    use HasUuids;

    protected $fillable = ['conversation_id', 'position', 'ai_request_id', 'role', 'body_encrypted'];

    protected $hidden = ['body_encrypted'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['body_encrypted' => 'encrypted'];
    }

    /**
     * @return BelongsTo<AiConversation, $this>
     */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(AiConversation::class, 'conversation_id');
    }
}
