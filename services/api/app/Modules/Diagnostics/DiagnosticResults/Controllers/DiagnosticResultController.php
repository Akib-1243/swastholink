<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticResults\Controllers;

use App\Modules\CareDelivery\Appointments\Services\ProviderCare;
use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\Clinical\PatientRecords\Controllers\ClinicalEntryController;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Services\ClinicalEntryService;
use App\Modules\Clinical\PatientRecords\Services\ClinicalRecordAccessLog;
use App\Modules\Diagnostics\DiagnosticOrders\Enums\DiagnosticOrderStatus;
use App\Modules\Diagnostics\DiagnosticOrders\Queries\DiagnosticOrderQuery;
use App\Modules\Diagnostics\DiagnosticResults\Enums\DiagnosticResultStatus;
use App\Modules\Diagnostics\DiagnosticResults\Models\DiagnosticReport;
use App\Modules\Diagnostics\DiagnosticResults\Requests\StoreDiagnosticResultRequest;
use App\Modules\Diagnostics\DiagnosticResults\Resources\DiagnosticReportResource;
use App\Modules\Diagnostics\DiagnosticResults\Services\ReportedValues;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\SharedServices\Notifications\Services\OutboxService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class DiagnosticResultController extends ClinicalEntryController
{
    public function __construct(
        ClinicalEntryService $entries,
        ClinicalRecordAccessLog $log,
        AuditService $audit,
        private OutboxService $outbox,
    ) {
        parent::__construct($entries, $log, $audit);
    }

    public function store(StoreDiagnosticResultRequest $request): JsonResponse
    {
        $orderId = $request->validated('orderId');
        if (! is_string($orderId)) {
            return $this->create($request);
        }

        // The report and the order transition share the route transaction.
        $care = app(ProviderCare::class);
        $order = app(DiagnosticOrderQuery::class)->writable($care)->where('patient_id', $request->validated('patientId'))->findOrFail($orderId);
        $response = null;
        $answer = function () use ($request, &$response): array {
            $response = $this->create($request);

            return ['result_id' => $response->getData()->id];
        };
        if ($request->validated('reportStatus') === DiagnosticResultStatus::Final->value) {
            // Only a final report answers the order and moves it to reported.
            app(ChangeCareStatus::class)->handle($order, $request->integer('orderVersion'), DiagnosticOrderStatus::Reported, $answer);
        } else {
            // A preliminary report is still only a draft of the answer: the order stays open.
            $order->newQuery()->lockForUpdate()->findOrFail($order->getKey());
            $order->refresh();
            abort_unless($order->version === $request->integer('orderVersion'), 409, 'This record was changed by someone else. Reload it and try again.');
            abort_unless($order->status === DiagnosticOrderStatus::Ordered, 409, "This cannot be done while the status is {$order->status->value}.");
            $answer();
        }
        $care->log($order->id, true);
        assert($response instanceof JsonResponse);

        // A final report that answers an order is the published result. Preliminary reports stay drafts.
        if ($request->validated('reportStatus') === DiagnosticResultStatus::Final->value) {
            $reportId = (string) $response->getData(true)['id'];
            $this->outbox->record('laboratory.report.published', 'diagnostic_report', $reportId, [
                'reportId' => $reportId,
                'orderId' => (string) $order->id,
            ], workspaceId: $order->workspace_id);
        }

        return $response;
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

    protected function respond(Request $request, ClinicalEntry $entry, int $status = 200): JsonResponse
    {
        $response = parent::respond($request, $entry, $status);
        /** @var array<string, mixed> $data */
        $data = $response->getData(true);

        return $response->setData([...$data, 'results' => $entry instanceof DiagnosticReport ? app(ReportedValues::class)->of($request, $entry) : []]);
    }
}
