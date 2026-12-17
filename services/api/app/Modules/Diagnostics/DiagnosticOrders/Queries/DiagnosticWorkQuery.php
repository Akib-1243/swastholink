<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticOrders\Queries;

use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Whoever may read the patient's diagnostic reports for the performing workspace may read the work on an order.
 *
 * @template TRecord of CareRecord
 *
 * @extends CareRecordQuery<TRecord>
 */
abstract class DiagnosticWorkQuery extends CareRecordQuery
{
    protected const string PATIENT = 'diagnostic_orders.patient_id';

    protected const string WORKSPACE = 'diagnostic_orders.performing_workspace_id';

    protected const ClinicalRecordKind KIND = ClinicalRecordKind::DiagnosticReport;

    protected function links(Model $record): array
    {
        return ['orderId' => 'diagnostic_order_items.order_id', 'orderItemId' => 'diagnostic_order_items.id'];
    }

    /**
     * @param  Builder<TRecord>  $work
     * @return Builder<TRecord>
     */
    protected function withOrder(Builder $work): Builder
    {
        $table = $work->getModel()->getTable();

        return $work->select("{$table}.*")->with(['item.order', 'item.test'])
            ->join('diagnostic_order_items', 'diagnostic_order_items.id', '=', "{$table}.order_item_id")
            ->join('diagnostic_orders', 'diagnostic_orders.id', '=', 'diagnostic_order_items.order_id');
    }
}
