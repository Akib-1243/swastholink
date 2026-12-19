<?php

declare(strict_types=1);

namespace App\Modules\Finance\Charges\Policies;

use App\Modules\Finance\Charges\Models\Charge;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a charge.
 *
 * Managers of the workspace change these records; readers may read them.
 *
 * @extends RecordPolicy<Charge>
 */
final class ChargePolicy extends RecordPolicy
{

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['billing_account_id' => 'billing_accounts', 'stay_id' => 'inpatient_stays', 'dispense_id' => 'medication_dispenses'];
}
