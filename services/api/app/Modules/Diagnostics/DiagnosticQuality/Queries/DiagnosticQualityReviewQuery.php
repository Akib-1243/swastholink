<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticQuality\Queries;

use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Diagnostics\DiagnosticQuality\Models\DiagnosticQualityReview;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @extends CareRecordQuery<DiagnosticQualityReview>
 */
final class DiagnosticQualityReviewQuery extends CareRecordQuery
{
    protected const string PATIENT = 'patient_records.patient_id';

    protected const string WORKSPACE = 'patient_records.workspace_id';

    protected const ClinicalRecordKind KIND = ClinicalRecordKind::DiagnosticReport;

    protected const bool PATIENT_READS = false;

    protected function records(): Builder
    {
        return DiagnosticQualityReview::query()->select('diagnostic_quality_reviews.*')->with(['report.record', 'reviewer.professional'])
            ->join('diagnostic_reports', 'diagnostic_reports.id', '=', 'diagnostic_quality_reviews.report_id')
            ->join('patient_records', 'patient_records.id', '=', 'diagnostic_reports.record_id');
    }

    protected function links(Model $record): array
    {
        return ['reportId' => 'diagnostic_quality_reviews.report_id'];
    }
}
