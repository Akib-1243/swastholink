<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticReports\Controllers;

use App\Modules\Clinical\PatientRecords\Services\ClinicalRecordAccessLog;
use App\Modules\Diagnostics\DiagnosticReports\Queries\DiagnosticReportQuery;
use App\Modules\Diagnostics\DiagnosticReports\Resources\DiagnosticReportResource;
use App\Modules\Diagnostics\DiagnosticResults\Models\DiagnosticReport;
use App\Modules\Diagnostics\DiagnosticResults\Services\ReportedValues;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Reading only. A report is written through `diagnostic-results`, so there is one way to make it. */
final class DiagnosticReportController
{
    public function __construct(private DiagnosticReportQuery $reports, private ReportedValues $values, private ClinicalRecordAccessLog $log) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate(['workspaceId' => ['sometimes', 'uuid'], 'patientId' => ['sometimes', 'nullable', 'uuid']]);
        $page = $this->reports->paginate($this->user($request), $filters['workspaceId'] ?? null, $filters['patientId'] ?? null, Page::size($request));
        $this->log->opened($request, array_filter(array_map(fn (DiagnosticReport $report) => $report->record, $page->items())));

        return Page::response($request, $page, DiagnosticReportResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $workspace = $request->validate(['workspaceId' => ['sometimes', 'uuid']])['workspaceId'] ?? null;
        $report = $this->reports->finished($this->user($request), $workspace)->with('record.amendments.author.professional')->findOrFail($id);
        $this->log->opened($request, array_filter([$report->record]));

        return response()->json([...(new DiagnosticReportResource($report))->resolve($request), 'results' => $this->values->of($request, $report)]);
    }

    private function user(Request $request): User
    {
        /** @var User */
        return $request->user();
    }
}
