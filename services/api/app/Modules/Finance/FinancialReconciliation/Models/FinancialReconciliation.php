<?php

declare(strict_types=1);

namespace App\Modules\Finance\FinancialReconciliation\Models;

use App\Modules\Finance\FinancialReconciliation\Enums\FinancialReconciliationStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `financial_reconciliations`.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string|null $settlement_id
 * @property \Illuminate\Support\Carbon $period_start
 * @property \Illuminate\Support\Carbon $period_end
 * @property int $expected_minor
 * @property int $actual_minor
 * @property string $currency
 * @property string $prepared_by
 * @property string|null $reviewed_by
 * @property \Illuminate\Support\Carbon|null $reviewed_at
 * @property string|null $notes
 * @property FinancialReconciliationStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class FinancialReconciliation extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'financial_reconciliations';

    protected $fillable = [
        'workspace_id',
        'settlement_id',
        'period_start',
        'period_end',
        'expected_minor',
        'actual_minor',
        'currency',
        'prepared_by',
        'reviewed_by',
        'reviewed_at',
        'notes',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'open'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'expected_minor' => 'integer',
            'actual_minor' => 'integer',
            'reviewed_at' => 'datetime',
            'version' => 'integer',
            'status' => FinancialReconciliationStatus::class,
        ];
    }
}
