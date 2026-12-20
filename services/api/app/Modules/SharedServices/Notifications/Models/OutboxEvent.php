<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Notifications\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * One reliable business event waiting to be delivered (transactional outbox).
 *
 * Written in the same transaction as the change it describes; the worker
 * (`outbox:dispatch`) delivers it to active webhook subscriptions and marks it
 * processed. Clients never read this table directly.
 *
 * @property string $id
 * @property string $event_type
 * @property string $subject_type
 * @property string $subject_id
 * @property string|null $organization_id
 * @property array<string, mixed> $payload
 * @property Carbon $available_at
 * @property Carbon|null $processed_at
 * @property int $attempts
 * @property string|null $last_error_code
 */
final class OutboxEvent extends Model
{
    use HasUuids;

    protected $table = 'outbox_events';

    protected $fillable = [
        'event_type', 'subject_type', 'subject_id', 'organization_id', 'payload', 'available_at',
        'processed_at', 'attempts', 'last_error_code',
    ];

    protected $attributes = ['attempts' => 0];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'available_at' => 'datetime',
            'processed_at' => 'datetime',
            'attempts' => 'integer',
        ];
    }

    /**
     * Events that are due and not yet processed.
     *
     * @param  Builder<OutboxEvent>  $query
     */
    public function scopeDue(Builder $query): void
    {
        $query->whereNull('processed_at')->where('available_at', '<=', now());
    }
}
