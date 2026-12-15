<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticResults\Models;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Diagnostics\DiagnosticResults\Enums\DiagnosticResultStatus;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * The result of one test: a title, the measured observations and an optional conclusion.
 *
 * @property string $title
 * @property string|null $conclusion
 * @property DiagnosticResultStatus $report_status
 * @property Carbon|null $issued_at
 */
final class DiagnosticReport extends ClinicalEntry
{
    protected $table = 'diagnostic_reports';

    protected $fillable = ['title', 'conclusion', 'report_status', 'issued_at'];

    protected $with = ['items'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['report_status' => DiagnosticResultStatus::class, 'issued_at' => 'datetime'];
    }

    public static function kind(): ClinicalRecordKind
    {
        return ClinicalRecordKind::DiagnosticReport;
    }

    /**
     * @return HasMany<DiagnosticResult, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(DiagnosticResult::class, 'report_id')->orderBy('observation_id');
    }

    /**
     * @param  list<string>  $observationIds
     */
    public function setObservations(array $observationIds): void
    {
        $this->items()->delete();
        $this->items()->createMany(array_map(fn (string $id): array => ['observation_id' => $id], $observationIds));
        $this->load('items');
    }
}
