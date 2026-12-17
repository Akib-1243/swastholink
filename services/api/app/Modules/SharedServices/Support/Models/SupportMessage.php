<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $support_ticket_id
 * @property string $author_user_id
 * @property string $body
 * @property \Illuminate\Support\Carbon $sent_at
 * @property int $version
 */
final class SupportMessage extends Model
{
    use HasUuids;

    protected $fillable = ['support_ticket_id', 'author_user_id', 'body', 'sent_at'];

    protected $table = 'support_messages';

    protected $attributes = ['version' => 1];

    protected $casts = [
        'sent_at' => 'immutable_datetime',
        'version' => 'integer',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(SupportTicket::class, 'support_ticket_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\Platform\Identity\Models\User::class, 'author_user_id');
    }
}
