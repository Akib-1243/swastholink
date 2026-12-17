<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $id
 * @property string $message_thread_id
 * @property string $sender_user_id
 * @property string $body
 * @property \Illuminate\Support\Carbon $sent_at
 * @property int $version
 */
final class Message extends Model
{
    use HasUuids;

    protected $fillable = ['message_thread_id', 'sender_user_id', 'body', 'sent_at'];

    protected $table = 'messages';

    protected $attributes = ['version' => 1];

    protected $casts = [
        'sent_at' => 'immutable_datetime',
        'version' => 'integer',
    ];

    public function thread(): BelongsTo
    {
        return $this->belongsTo(MessageThread::class, 'message_thread_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\Platform\Identity\Models\User::class, 'sender_user_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(MessageAttachment::class, 'message_id');
    }
}
