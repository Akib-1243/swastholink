<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Fulfillment\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `fulfillment_events`.
 *
 * @property string $id
 * @property string $order_item_id
 * @property string $event_type
 * @property string|null $note
 * @property string|null $actor_id
 * @property \Illuminate\Support\Carbon $occurred_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class FulfillmentEvent extends Model
{
    use HasUuids;

    protected $table = 'fulfillment_events';

    protected $fillable = [
        'order_item_id',
        'event_type',
        'note',
        'actor_id',
        'occurred_at',
    ];

    protected $attributes = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'occurred_at' => 'datetime',
        ];
    }
}
