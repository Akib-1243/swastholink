<?php

declare(strict_types=1);

namespace App\Modules\Finance\Charges\Models;

use App\Modules\Finance\Charges\Enums\ChargeStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `charges`.
 *
 * @property string $id
 * @property string $patient_id
 * @property string $workspace_id
 * @property string $billing_account_id
 * @property string|null $encounter_id
 * @property string|null $stay_id
 * @property string|null $order_item_id
 * @property string|null $diagnostic_order_item_id
 * @property string|null $dispense_id
 * @property string $description
 * @property string $quantity
 * @property int $unit_minor
 * @property int $amount_minor
 * @property string $currency
 * @property \Illuminate\Support\Carbon $charged_at
 * @property string $created_by
 * @property ChargeStatus $status
 * @property string|null $void_reason_code
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class Charge extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'charges';

    protected $fillable = [
        'patient_id',
        'workspace_id',
        'billing_account_id',
        'encounter_id',
        'stay_id',
        'order_item_id',
        'diagnostic_order_item_id',
        'dispense_id',
        'description',
        'quantity',
        'unit_minor',
        'amount_minor',
        'currency',
        'charged_at',
        'created_by',
        'status',
        'void_reason_code',
    ];

    protected $attributes = ['version' => 1, 'status' => 'open'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'unit_minor' => 'integer',
            'amount_minor' => 'integer',
            'charged_at' => 'datetime',
            'version' => 'integer',
            'status' => ChargeStatus::class,
        ];
    }
}
