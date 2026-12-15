<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticResults\Controllers;

use App\Modules\Clinical\Observations\Models\Observation;
use App\Modules\Clinical\PatientRecords\Controllers\ClinicalEntryController;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Queries\LongitudinalClinicalRecordQuery;
use App\Modules\Clinical\PatientRecords\Services\ClinicalRecordContents;
use App\Modules\Diagnostics\DiagnosticResults\Models\DiagnosticReport;
use App\Modules\Diagnostics\DiagnosticResults\Requests\StoreDiagnosticResultRequest;
use App\Modules\Diagnostics\DiagnosticResults\Resources\DiagnosticReportResource;
use App\Modules\PersonalHealth\HealthTimeline\Resources\HealthRecordResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class DiagnosticResultController extends ClinicalEntryController
{
    public function store(StoreDiagnosticResultRequest $request): JsonResponse
    {
        return $this->create($request);
    }

    public function amend(StoreDiagnosticResultRequest $request, string $id): JsonResponse
    {
        return $this->correct($request, $id);
    }

    protected function entry(): ClinicalEntry
    {
        return new DiagnosticReport;
    }

    protected function resource(): string
    {
        return DiagnosticReportResource::class;
    }

    /** Adds the measured values. They need their own consent, so a reader may see fewer than `observationIds`. */
    protected function respond(Request $request, ClinicalEntry $entry, int $status = 200): JsonResponse
    {
        $response = parent::respond($request, $entry, $status);
        $values = app(LongitudinalClinicalRecordQuery::class)->readableBy($request->user())->current()
            ->whereIn('patient_records.id', Observation::query()
                ->whereIn('id', $entry instanceof DiagnosticReport ? $entry->items()->reorder()->select('observation_id') : [])->select('record_id'))
            ->orderBy('event_at')->orderBy('id')->get();
        app(ClinicalRecordContents::class)->load($values);
        $this->log->opened($request, $values);

        /** @var array<string, mixed> $data */
        $data = $response->getData(true);

        return $response->setData([...$data, 'results' => HealthRecordResource::collection($values)->resolve($request)]);
    }
}
