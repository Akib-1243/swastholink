<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticOrders\Resources;

use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;
use App\Modules\Diagnostics\DiagnosticOrders\Models\DiagnosticOrder;
use App\Modules\Diagnostics\DiagnosticOrders\Models\DiagnosticOrderItem;

final class DiagnosticOrderResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var DiagnosticOrder $order */
        $order = $this->resource;

        return [
            'patientId' => $order->patient_id,
            'workspaceId' => $order->workspace_id,
            'professionalId' => $order->professional_id,
            'testName' => $order->test_name,
            'items' => $order->items->map(fn (DiagnosticOrderItem $item): array => [
                'id' => $item->id, 'testId' => $item->test_id, 'testName' => $item->test->name, 'specimenType' => $item->test->specimen_type,
            ])->values()->all(),
            'performingWorkspaceId' => $order->performing_workspace_id,
            'priority' => $order->priority->value,
            'clinicalReason' => $order->clinical_reason,
            'resultId' => $order->result_id,
        ];
    }
}
