<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticOrders\Resources;

use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;
use App\Modules\Diagnostics\DiagnosticOrders\Models\DiagnosticWorkRecord;

abstract class DiagnosticWorkResource extends CareRecordResource
{
    /**
     * @return array<string, mixed>
     */
    abstract protected function details(): array;

    protected function content(): array
    {
        /** @var DiagnosticWorkRecord $work */
        $work = $this->resource;

        return [
            'orderId' => $work->item->order_id,
            'orderItemId' => $work->order_item_id,
            'testName' => $work->item->test->name,
            'patientId' => $work->patientId(),
            'workspaceId' => $work->workspaceId(),
            ...$this->details(),
        ];
    }
}
