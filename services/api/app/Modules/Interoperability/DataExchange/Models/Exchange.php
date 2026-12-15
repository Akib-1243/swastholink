<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\DataExchange\Models;

use App\Modules\Interoperability\ConnectionManagement\Models\IntegrationConnection;
use App\Modules\Interoperability\DataExchange\Enums\ExchangeErrorCode;
use App\Modules\Interoperability\DataExchange\Enums\ExchangeStatus;
use App\Modules\Interoperability\DataTransformation\Models\TransformationOutcome;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * One bundle sent by an external system, and what became of it.
 *
 * @property string $id
 * @property string $connection_id
 * @property string $direction
 * @property string $idempotency_key
 * @property string $payload_digest
 * @property string|null $payload
 * @property ExchangeStatus $status
 * @property ExchangeErrorCode|null $error_code
 * @property int $attempts
 * @property string $correlation_id
 * @property Carbon $received_at
 * @property Carbon|null $completed_at
 */
final class Exchange extends Model
{
    use HasUuids;

    /** How long a bundle waits for a retry. */
    public const int PAYLOAD_DAYS = 7;

    protected $table = 'exchange_transactions';

    protected $fillable = ['connection_id', 'direction', 'idempotency_key', 'payload_digest', 'payload', 'status', 'error_code', 'attempts', 'correlation_id', 'received_at', 'completed_at'];

    protected $hidden = ['payload'];

    protected $attributes = ['attempts' => 0];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'encrypted',
            'status' => ExchangeStatus::class,
            'error_code' => ExchangeErrorCode::class,
            'attempts' => 'integer',
            'received_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Not imported yet, and still holding its bundle.
     *
     * @param  Builder<Exchange>  $query
     */
    public function scopeRetryable(Builder $query): void
    {
        $query->whereNotNull('payload')->where('status', '!=', ExchangeStatus::Completed)->where('received_at', '>', now()->subDays(self::PAYLOAD_DAYS));
    }

    public function isRetryable(): bool
    {
        return $this->getRawOriginal('payload') !== null && $this->status !== ExchangeStatus::Completed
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
     * @return HasMany<TransformationOutcome, $this>
     */
    public function outcomes(): HasMany
    {
        return $this->hasMany(TransformationOutcome::class, 'exchange_id')->orderBy('attempt')->orderBy('id');
    }
}
