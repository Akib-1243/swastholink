<?php

declare(strict_types=1);

namespace App\Modules\Finance\FinancialReconciliation\Models;

use App\Modules\Finance\FinancialReconciliation\Enums\FinancialReconciliationStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A financial reconciliations moving through its approved steps.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string|null $reviewed_by
 * @property Carbon|null $reviewed_at
 * @property string|null $prepared_by
 * @property string|null $reviewed_by
 * @property FinancialReconciliationStatus $status
 * @property int $version
 *
 * @method static Builder<FinancialReconciliation> open()
 */
final class FinancialReconciliation extends Model
{
    use HasSteps;
    use HasUuids;

    protected $table = 'financial_reconciliations';

    protected $fillable = [
        'workspace_id', 'status', 'version',
        'reviewed_by',
        'reviewed_at',
        'prepared_by', 'reviewed_by',
    ];

    protected $attributes = ['status' => 'open', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => FinancialReconciliationStatus::class];
    }

    /**
     * @param  Builder<FinancialReconciliation>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereIn('status', FinancialReconciliationStatus::OPEN);
    }
}
