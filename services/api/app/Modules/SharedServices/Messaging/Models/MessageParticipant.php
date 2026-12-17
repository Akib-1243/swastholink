<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $message_thread_id
 * @property string $user_id
 * @property \Illuminate\Support\Carbon|null $last_read_at
 * @property int $version
 */
final class MessageParticipant extends Model
{
    use HasUuids;

    protected $fillable = ['message_thread_id', 'user_id', 'last_read_at'];

    protected $table = 'message_participants';

    protected $attributes = ['version' => 1];

    protected $casts = [
        'last_read_at' => 'immutable_datetime',
        'version' => 'integer',
    ];

    public function thread(): BelongsTo
    {
        return $this->belongsTo(MessageThread::class, 'message_thread_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\Platform\Identity\Models\User::class, 'user_id');
    }
}
