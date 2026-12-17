<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticOrders\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Work on one test of an order. The patient comes from the order, and the workspace is the one that performs it.
 *
 * @property string $order_item_id
 * @property-read DiagnosticOrderItem $item
 */
abstract class DiagnosticWorkRecord extends CareRecord
{
    /**
     * @return BelongsTo<DiagnosticOrderItem, $this>
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(DiagnosticOrderItem::class, 'order_item_id');
    }

    public function patientId(): string
    {
        return $this->item->order->patient_id;
    }

    public function workspaceId(): string
    {
        return (string) $this->item->order->performing_workspace_id;
    }
}
