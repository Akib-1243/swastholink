<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticOrders\Services;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Diagnostics\DiagnosticOrders\Enums\DiagnosticOrderStatus;
use App\Modules\Diagnostics\DiagnosticOrders\Models\DiagnosticOrder;
use App\Modules\Diagnostics\DiagnosticOrders\Models\DiagnosticOrderItem;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;

/** Finds a line of an order for the modules that do the work, and decides who may do it. */
final class DiagnosticOrderAccess
{
    public function __construct(private ConsentEvaluationService $consents, private ProviderAccess $providers) {}

    /** A line the user may work on now. Holds the order, so nobody cancels it meanwhile. Call inside a transaction. */
    public function lockItem(User $user, string $itemId): DiagnosticOrderItem
    {
        $item = DiagnosticOrderItem::query()->with(['order', 'test'])->whereHas('order', fn ($q) => $q
            ->whereExists($this->consents->sharing($user, ClinicalRecordKind::DiagnosticReport, 'diagnostic_orders.patient_id', 'diagnostic_orders.performing_workspace_id')))
            ->findOrFail($itemId);
        $this->authorizeClinician($user, $item->order->patient_id, (string) $item->order->performing_workspace_id);
        $this->lockOpen($item->order);

        return $item;
    }

    /** Nothing more is done for a cancelled order. */
    public function lockOpen(DiagnosticOrder $order): void
    {
        DiagnosticOrder::query()->whereKey($order->id)->lockForUpdate()->sole();
        $order->refresh();
        abort_if($order->status === DiagnosticOrderStatus::Cancelled, 409, 'This order was cancelled.');
    }

    public function authorizeClinician(User $user, string $patientId, string $workspaceId, ?string $recordId = null): void
    {
        abort_unless($this->providers->professional($user) !== null
            && $this->consents->mayWrite($user, $patientId, $workspaceId, ClinicalRecordKind::DiagnosticReport, $recordId), 403,
            'Only a verified professional of the workspace can do this, while the patient agrees.');
    }
}
