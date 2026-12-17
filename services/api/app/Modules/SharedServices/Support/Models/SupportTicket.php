<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $id
 * @property string $requester_id
 * @property string|null $workspace_id
 * @property string $category
 * @property string $subject
 * @property string $body
 * @property string $status
 * @property string $priority
 * @property \Illuminate\Support\Carbon|null $resolved_at
 * @property int $version
 */
final class SupportTicket extends Model
{
    use HasUuids;

    protected $fillable = ['requester_id', 'workspace_id', 'category', 'subject', 'body',
        'status', 'priority', 'resolved_at'];

    protected $table = 'support_tickets';

    protected $attributes = ['version' => 1];

    protected $casts = [
        'resolved_at' => 'immutable_datetime',
        'version' => 'integer',
    ];

    public function requester(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\Platform\Identity\Models\User::class, 'requester_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(SupportMessage::class, 'support_ticket_id');
    }
}
