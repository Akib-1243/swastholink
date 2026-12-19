<?php

declare(strict_types=1);

namespace App\Modules\Finance\Commissions\Models;

use App\Modules\Finance\Commissions\Enums\CommissionStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `commissions`.
 *
 * @property string $id
 * @property string $payment_id
 * @property string $beneficiary_id
 * @property string $rate_percent
 * @property int $amount_minor
 * @property string $currency
 * @property CommissionStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class Commission extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'commissions';

    protected $fillable = [
        'payment_id',
        'beneficiary_id',
        'rate_percent',
        'amount_minor',
        'currency',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'accrued'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount_minor' => 'integer',
            'version' => 'integer',
            'status' => CommissionStatus::class,
        ];
    }
}
