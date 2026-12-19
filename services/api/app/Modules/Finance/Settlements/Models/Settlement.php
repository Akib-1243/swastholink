<?php

declare(strict_types=1);

namespace App\Modules\Finance\Settlements\Models;

use App\Modules\Finance\Settlements\Enums\SettlementStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `settlements`.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $gateway
 * @property string $gateway_ref
 * @property int $gross_minor
 * @property int $fee_minor
 * @property int $net_minor
 * @property string $currency
 * @property \Illuminate\Support\Carbon $period_start
 * @property \Illuminate\Support\Carbon $period_end
 * @property \Illuminate\Support\Carbon|null $settled_at
 * @property SettlementStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class Settlement extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'settlements';

    protected $fillable = [
        'workspace_id',
        'gateway',
        'gateway_ref',
        'gross_minor',
        'fee_minor',
        'net_minor',
        'currency',
        'period_start',
        'period_end',
        'settled_at',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'expected'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'gross_minor' => 'integer',
            'fee_minor' => 'integer',
            'net_minor' => 'integer',
            'period_start' => 'date',
            'period_end' => 'date',
            'settled_at' => 'datetime',
            'version' => 'integer',
            'status' => SettlementStatus::class,
        ];
    }
}
