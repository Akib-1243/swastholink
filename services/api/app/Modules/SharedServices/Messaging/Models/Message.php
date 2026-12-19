<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One message. It never changes.
 *
 * @property string $id
 * @property string $thread_id
 * @property string $sender_id
 * @property string $body_encrypted Encrypted before it is stored.
 * @property Carbon $sent_at
 * @property-read MessageThread $thread
 */
final class Message extends Model
{
    use HasUuids;

    /** Two messages can arrive in one second. */
    protected $dateFormat = 'Y-m-d H:i:s.u';

    protected $fillable = ['thread_id', 'sender_id', 'body_encrypted', 'sent_at'];

    protected $hidden = ['body_encrypted'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['body_encrypted' => 'encrypted', 'sent_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<MessageThread, $this>
     */
    public function thread(): BelongsTo
    {
        return $this->belongsTo(MessageThread::class, 'thread_id');
    }
}
