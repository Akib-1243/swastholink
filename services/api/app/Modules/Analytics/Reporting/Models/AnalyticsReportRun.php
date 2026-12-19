<?php

declare(strict_types=1);

namespace App\Modules\Analytics\Reporting\Models;

use App\Modules\Analytics\Reporting\Enums\AnalyticsReportRunStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `analytics_report_runs`.
 *
 * @property string $id
 * @property string|null $workspace_id
 * @property string $requested_by
 * @property string $report_kind
 * @property string $purpose
 * @property array<string, mixed> $parameters
 * @property int $smallest_group
 * @property string|null $document_id
 * @property AnalyticsReportRunStatus $status
 * @property \Illuminate\Support\Carbon|null $finished_at
 * @property string|null $error_code
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class AnalyticsReportRun extends Model
{
    use HasUuids;

    protected $table = 'analytics_report_runs';

    protected $fillable = [
        'workspace_id',
        'requested_by',
        'report_kind',
        'purpose',
        'parameters',
        'smallest_group',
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
            'parameters' => 'array',
            'smallest_group' => 'integer',
            'finished_at' => 'datetime',
            'status' => AnalyticsReportRunStatus::class,
        ];
    }
}
