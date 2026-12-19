<?php

declare(strict_types=1);

namespace App\Modules\Finance\FinancialReporting\Models;

use App\Modules\Finance\FinancialReporting\Enums\FinancialReportRunStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `financial_report_runs`.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $requested_by
 * @property string $report_type
 * @property \Illuminate\Support\Carbon $period_start
 * @property \Illuminate\Support\Carbon $period_end
 * @property string|null $document_id
 * @property FinancialReportRunStatus $status
 * @property \Illuminate\Support\Carbon|null $finished_at
 * @property string|null $error_code
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class FinancialReportRun extends Model
{
    use HasUuids;

    protected $table = 'financial_report_runs';

    protected $fillable = [
        'workspace_id',
        'requested_by',
        'report_type',
        'period_start',
        'period_end',
        'document_id',
        'status',
        'finished_at',
        'error_code',
    ];

    protected $attributes = ['status' => 'queued'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'finished_at' => 'datetime',
            'status' => FinancialReportRunStatus::class,
        ];
    }
}
