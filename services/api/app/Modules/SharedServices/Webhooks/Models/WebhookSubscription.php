<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Webhooks\Models;

use App\Modules\SharedServices\Webhooks\Enums\WebhookSubscriptionStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `webhook_subscriptions`.
 *
 * @property string $id
 * @property string $connection_id
 * @property string $event_type
 * @property string $target_url
 * @property string $secret_encrypted
 * @property \Illuminate\Support\Carbon|null $secret_rotated_at
 * @property WebhookSubscriptionStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class WebhookSubscription extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'webhook_subscriptions';

    protected $fillable = [
        'connection_id',
        'event_type',
        'target_url',
        'secret_encrypted',
        'secret_rotated_at',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'active'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'secret_encrypted' => 'encrypted',
            'secret_rotated_at' => 'datetime',
            'version' => 'integer',
            'status' => WebhookSubscriptionStatus::class,
        ];
    }
}
