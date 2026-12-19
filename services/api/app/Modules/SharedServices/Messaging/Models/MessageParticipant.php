<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Models;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Messaging\Enums\ParticipantStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Who reads a conversation, and up to which message.
 *
 * @property string $id
 * @property string $thread_id
 * @property string $user_id
 * @property ParticipantStatus $status
 * @property Carbon|null $last_read_at
 * @property-read User $user
 */
final class MessageParticipant extends Model
{
    use HasUuids;

    /** Two messages can arrive in one second. */
    protected $dateFormat = 'Y-m-d H:i:s.u';

    protected $fillable = ['thread_id', 'user_id', 'status', 'last_read_at'];

    protected $attributes = ['status' => 'active'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => ParticipantStatus::class, 'last_read_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
