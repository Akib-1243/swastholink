<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Notifications\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A message for one account: a reminder, a result, or a change.
 *
 * @property string $id
 * @property int $user_id
 * @property string $category
 * @property string $title
 * @property string $body
 * @property string|null $action_url
 * @property \Illuminate\Support\Carbon|null $read_at
 */
final class Notification extends Model
{
    use HasUuids;

    protected $fillable = ['user_id', 'category', 'title', 'body', 'action_url', 'read_at'];

    protected $casts = ['read_at' => 'immutable_datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\Platform\Identity\Models\User::class, 'user_id');
    }
}
