<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Webhooks\Models;

use App\Modules\SharedServices\Notifications\Models\OutboxEvent;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One delivery of one outbox event to one webhook subscription.
 *
 * The unique key (subscription_id, outbox_event_id) means a second dispatch
 * run reuses this row instead of sending the event twice.
 *
 * @property string $id
 * @property string $subscription_id
 * @property string $outbox_event_id
 * @property int $attempts
 * @property int|null $response_code
 * @property Carbon|null $next_attempt_at
 * @property Carbon|null $delivered_at
 * @property string $status
 */
final class WebhookDelivery extends Model
{
    use HasUuids;

    public const string STATUS_PENDING = 'pending';

    public const string STATUS_DELIVERED = 'delivered';

    public const string STATUS_FAILED = 'failed';

    protected $table = 'webhook_deliveries';

    protected $fillable = [
        'subscription_id', 'outbox_event_id', 'attempts', 'response_code',
        'next_attempt_at', 'delivered_at', 'status',
    ];

    protected $attributes = ['status' => self::STATUS_PENDING, 'attempts' => 0];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'attempts' => 'integer',
            'response_code' => 'integer',
            'next_attempt_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<WebhookSubscription, $this>
     */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(WebhookSubscription::class, 'subscription_id');
    }

    /**
     * @return BelongsTo<OutboxEvent, $this>
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(OutboxEvent::class, 'outbox_event_id');
    }
}
