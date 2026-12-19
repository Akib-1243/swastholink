<?php

declare(strict_types=1);

namespace App\Modules\Finance\Charges\Queries;

use App\Modules\Finance\Charges\Models\Charge;
use App\Modules\Finance\Charges\Policies\ChargePolicy;
use App\Shared\Records\RecordQuery;

/**
 * The charge records a user may see.
 *
 * @extends RecordQuery<Charge>
 */
final class ChargeQuery extends RecordQuery
{
    protected const array FILTERS = [
        'patientId' => 'patient_id',
        'workspaceId' => 'workspace_id',
        'billingAccountId' => 'billing_account_id',
        'encounterId' => 'encounter_id',
        'stayId' => 'stay_id',
        'orderItemId' => 'order_item_id',
        'diagnosticOrderItemId' => 'diagnostic_order_item_id',
        'dispenseId' => 'dispense_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(ChargePolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return Charge::class;
    }
}
