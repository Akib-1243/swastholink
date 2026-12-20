<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Models;

use App\Modules\Interoperability\ConnectionManagement\Models\IntegrationConnection;
use App\Modules\Interoperability\DataExchange\Models\Exchange;
use App\Modules\Interoperability\IntegrationGateway\Enums\InboundMessageStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One message received from a connected system, whatever became of it (gap G-19).
 *
 * @property string $id
 * @property string $connection_id
 * @property string $message_key
 * @property string $channel
 * @property string|null $message_type
 * @property string $payload_digest
 * @property string|null $payload
 * @property InboundMessageStatus $status
 * @property string|null $error_code
 * @property string|null $error_detail
 * @property int $attempts
 * @property string|null $exchange_id
 * @property string $correlation_id
 * @property Carbon $received_at
 * @property Carbon|null $processed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read IntegrationConnection|null $connection
 * @property-read Exchange|null $exchange
 */
final class InboundMessage extends Model
{
    use HasUuids;

    /** How long the raw message waits for a replay. */
    public const int PAYLOAD_DAYS = 7;

    public const string CHANNEL_FHIR = 'fhir_r4';

    public const string CHANNEL_HL7_V2 = 'hl7_v2';

    public const string CHANNEL_JSON = 'json';

    public const array CHANNELS = [self::CHANNEL_FHIR, self::CHANNEL_HL7_V2, self::CHANNEL_JSON];

    protected $table = 'inbound_messages';

    protected $fillable = [
        'connection_id', 'message_key', 'channel', 'message_type', 'payload_digest', 'payload',
        'status', 'error_code', 'error_detail', 'attempts', 'exchange_id', 'correlation_id',
        'received_at', 'processed_at',
    ];

    protected $hidden = ['payload'];

    protected $attributes = ['status' => 'received', 'attempts' => 0];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'encrypted',
            'status' => InboundMessageStatus::class,
            'attempts' => 'integer',
            'received_at' => 'datetime',
            'processed_at' => 'datetime',
        ];
    }

    /** Not through yet, and still holding its message within the replay window. */
    public function isReplayable(): bool
    {
        return $this->getRawOriginal('payload') !== null
            && $this->status !== InboundMessageStatus::Processed
            && $this->received_at->gt(now()->subDays(self::PAYLOAD_DAYS));
    }

    /**
     * @return BelongsTo<IntegrationConnection, $this>
     */
    public function connection(): BelongsTo
    {
        return $this->belongsTo(IntegrationConnection::class, 'connection_id');
    }

    /**
     * @return BelongsTo<Exchange, $this>
     */
    public function exchange(): BelongsTo
    {
        return $this->belongsTo(Exchange::class, 'exchange_id');
    }
}
