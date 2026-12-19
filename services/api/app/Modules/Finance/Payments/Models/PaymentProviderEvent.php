<?php

declare(strict_types=1);

namespace App\Modules\Finance\Payments\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $payment_id
 * @property string $event_type
 * @property array<string, mixed>|null $payload
 * @property \Illuminate\Support\Carbon $occurred_at
 * @property int $version
 */
final class PaymentProviderEvent extends Model
{
    use HasUuids;

    protected $fillable = ['payment_id', 'event_type', 'payload', 'occurred_at', 'gateway', 'event_ref', 'signature_valid', 'payload_digest', 'processed_outcome'];

    protected $table = 'payment_provider_events';

    protected $attributes = ['version' => 1];

    protected $casts = [
        'payload' => 'array',
        'occurred_at' => 'immutable_datetime',
        'signature_valid' => 'boolean',
        'version' => 'integer',
    ];

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class, 'payment_id');
    }
}
