<?php

declare(strict_types=1);

namespace App\Modules\Finance\Refunds\Models;

use App\Modules\Finance\Refunds\Enums\RefundStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `refunds`.
 *
 * @property string $id
 * @property string $payment_id
 * @property string $currency
 * @property int $amount_minor
 * @property string $reason_code
 * @property string $requested_by
 * @property string|null $approved_by
 * @property \Illuminate\Support\Carbon|null $approved_at
 * @property string|null $gateway_ref
 * @property string $idempotency_key
 * @property RefundStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class Refund extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'refunds';

    protected $fillable = [
        'payment_id',
        'currency',
        'amount_minor',
        'reason_code',
        'requested_by',
        'approved_by',
        'approved_at',
        'gateway_ref',
        'idempotency_key',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'requested'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount_minor' => 'integer',
            'approved_at' => 'datetime',
            'version' => 'integer',
            'status' => RefundStatus::class,
        ];
    }
}
