<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Prescriptions\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;
use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\MedicationManagement\Prescriptions\Models\Prescription;
use App\Modules\MedicationManagement\Prescriptions\Queries\PrescriptionWorkQuery;
use App\Modules\MedicationManagement\Prescriptions\Services\PrescriptionAccess;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;

/** For work that only the workspace of the prescription may change. */
abstract class PrescriptionWorkController extends CareRecordController
{
    /**
     * @param  PrescriptionWorkQuery<covariant CareRecord>  $records
     */
    public function __construct(
        PrescriptionWorkQuery $records,
        CareAccess $access,
        ChangeCareStatus $change,
        AuditService $audit,
        protected PrescriptionAccess $prescriptions,
    ) {
        parent::__construct($records, $access, $change, $audit);
    }

    abstract protected function prescriptionOf(CareRecord $record): Prescription;

    protected function authorizeStep(User $user, CareRecord $record, CareStatus $next): void
    {
        $this->prescriptions->authorizeClinician($user, $this->prescriptionOf($record)->patientRecord());
    }
}
