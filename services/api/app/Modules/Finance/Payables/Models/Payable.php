<?php

declare(strict_types=1);

namespace App\Modules\Finance\Payables\Models;

use App\Modules\Finance\Payables\Enums\PayableStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `payables`.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $counterparty_id
 * @property string|null $purchase_order_id
 * @property string $bill_reference
 * @property int $amount_minor
 * @property int $paid_minor
 * @property string $currency
 * @property \Illuminate\Support\Carbon|null $due_at
 * @property string|null $approved_by
 * @property PayableStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class Payable extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'payables';

    protected $fillable = [
        'workspace_id',
        'counterparty_id',
        'purchase_order_id',
        'bill_reference',
        'amount_minor',
        'paid_minor',
        'currency',
        'due_at',
        'approved_by',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'open', 'paid_minor' => 0];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount_minor' => 'integer',
            'paid_minor' => 'integer',
            'due_at' => 'datetime',
            'version' => 'integer',
            'status' => PayableStatus::class,
        ];
    }
}
