<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticQuality\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\Diagnostics\DiagnosticQuality\Enums\QualityOutcome;
use App\Modules\Diagnostics\DiagnosticResults\Models\DiagnosticReport;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A second professional's opinion on a report. It changes nothing in the report.
 *
 * @property string $report_id
 * @property string $reviewer_id
 * @property QualityOutcome $outcome
 * @property string|null $comment
 * @property Carbon $reviewed_at
 * @property-read DiagnosticReport $report
 * @property-read User|null $reviewer
 */
final class DiagnosticQualityReview extends CareRecord
{
    public const null UPDATED_AT = null;

    protected $fillable = ['report_id', 'reviewer_id', 'outcome', 'comment', 'reviewed_at'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['outcome' => QualityOutcome::class, 'reviewed_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<DiagnosticReport, $this>
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(DiagnosticReport::class, 'report_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function patientId(): string
    {
        return (string) $this->report->record?->patient_id;
    }

    public function workspaceId(): string
    {
        return (string) $this->report->record?->workspace_id;
    }
}
