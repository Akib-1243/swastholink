<?php

declare(strict_types=1);

namespace App\Modules\Finance\Compensation\Models;

use App\Modules\Finance\Compensation\Enums\CompensationEntryStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `compensation_entries`.
 *
 * @property string $id
 * @property string $membership_id
 * @property \Illuminate\Support\Carbon $period_start
 * @property \Illuminate\Support\Carbon $period_end
 * @property string $component
 * @property int $amount_minor
 * @property string $currency
 * @property string|null $approved_by
 * @property CompensationEntryStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class CompensationEntry extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'compensation_entries';

    protected $fillable = [
        'membership_id',
        'period_start',
        'period_end',
        'component',
        'amount_minor',
        'currency',
        'approved_by',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'draft'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'amount_minor' => 'integer',
            'version' => 'integer',
            'status' => CompensationEntryStatus::class,
        ];
    }
}
