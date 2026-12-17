<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticOrders\Actions;

use App\Modules\CareDelivery\Appointments\Services\ProviderCare;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Diagnostics\DiagnosticOrders\Enums\DiagnosticOrderPriority;
use App\Modules\Diagnostics\DiagnosticOrders\Enums\DiagnosticOrderStatus;
use App\Modules\Diagnostics\DiagnosticOrders\Models\DiagnosticOrder;
use App\Modules\Diagnostics\DiagnosticOrders\Requests\StoreDiagnosticOrderRequest;
use App\Modules\Diagnostics\TestCatalog\Models\DiagnosticTest;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Privacy\ConsentManagement\Enums\ConsentAction;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Call inside a transaction. */
final class CreateDiagnosticOrder
{
    public function __construct(private ConsentEvaluationService $consents) {}

    public function handle(StoreDiagnosticOrderRequest $request, ProviderCare $care): DiagnosticOrder
    {
        abort_if($care->professional === null, 403);
        $patient = $request->string('patientId')->toString();
        abort_unless($care->orderPatients('write')->where('patient_id', $patient)->exists()
            && $care->orderPatients('read')->where('patient_id', $patient)->exists(), 403);
        Patient::query()->whereKey($patient)->lockForUpdate()->firstOrFail();

        $tests = $this->tests($request);
        $order = new DiagnosticOrder([
            'workspace_id' => $care->workspace,
            'professional_id' => $care->professional,
            'patient_id' => $patient,
            'test_name' => $tests === [] ? $request->validated('testName') : Str::limit(implode(', ', array_map(fn (DiagnosticTest $test): string => $test->name, $tests)), 250),
            'performing_workspace_id' => $tests === [] ? null : $this->performer($request, $care, $patient),
            'priority' => $request->validated('priority') ?? DiagnosticOrderPriority::Routine,
            'clinical_reason' => $request->validated('clinicalReason'),
        ]);
        abort_if(DiagnosticOrder::query()->where($order->only(['workspace_id', 'professional_id', 'patient_id', 'test_name']))
            ->where('status', DiagnosticOrderStatus::Ordered)->exists(), 409, 'You already ordered this for the patient.');
        $order->save();
        foreach ($tests as $place => $test) {
            $order->items()->create(['position' => $place + 1, 'test_id' => $test->id]);
        }
        $care->log($order->id, true);

        return $order->load('items.test');
    }

    /**
     * @return list<DiagnosticTest>
     */
    private function tests(StoreDiagnosticOrderRequest $request): array
    {
        /** @var list<array{testId: string}> $items */
        $items = $request->validated('items') ?? [];
        $found = DiagnosticTest::query()->whereKey(array_column($items, 'testId'))->where('status', 'active')->get()->keyBy('id');
        $tests = [];
        foreach ($items as $place => $item) {
            $tests[] = $found->get(Str::lower($item['testId']))
                ?? throw ValidationException::withMessages(["items.{$place}.testId" => ['This test is not available.']]);
        }

        return $tests;
    }

    /** Another workspace needs its own consent, or it could never open the order. */
    private function performer(StoreDiagnosticOrderRequest $request, ProviderCare $care, string $patient): string
    {
        $workspace = $request->validated('performingWorkspaceId') ?? $care->workspace;
        foreach ($workspace === $care->workspace ? [] : ConsentAction::cases() as $action) {
            if (! $this->consents->workspaceMay($action, $patient, $workspace, ClinicalRecordKind::DiagnosticReport)) {
                throw ValidationException::withMessages(['performingWorkspaceId' => ['The patient has not shared diagnostic reports with this provider.']]);
            }
        }

        return $workspace;
    }
}
