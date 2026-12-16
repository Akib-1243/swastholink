<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationAdministration\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\MedicationManagement\MedicationAdministration\Actions\CreateMedicationAdministration;
use App\Modules\MedicationManagement\MedicationAdministration\Enums\MedicationAdministrationStatus;
use App\Modules\MedicationManagement\MedicationAdministration\Models\MedicationAdministration;
use App\Modules\MedicationManagement\MedicationAdministration\Queries\MedicationAdministrationQuery;
use App\Modules\MedicationManagement\MedicationAdministration\Requests\EndMedicationAdministrationRequest;
use App\Modules\MedicationManagement\MedicationAdministration\Requests\StoreMedicationAdministrationRequest;
use App\Modules\MedicationManagement\MedicationAdministration\Resources\MedicationAdministrationResource;
use App\Modules\MedicationManagement\Prescriptions\Controllers\PrescriptionWorkController;
use App\Modules\MedicationManagement\Prescriptions\Models\Prescription;
use App\Modules\MedicationManagement\Prescriptions\Services\PrescriptionAccess;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;

final class MedicationAdministrationController extends PrescriptionWorkController
{
    public function __construct(MedicationAdministrationQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit, PrescriptionAccess $prescriptions)
    {
        parent::__construct($records, $access, $change, $audit, $prescriptions);
    }

    public function store(StoreMedicationAdministrationRequest $request, CreateMedicationAdministration $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    public function give(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->move($request, $record, MedicationAdministrationStatus::Given, function () use ($request, $record): array {
            $this->prescriptions->lockUsable($this->prescriptionOf($record));

            return ['administered_at' => now(), 'administered_by' => $this->user($request)->id];
        });
    }

    public function miss(EndMedicationAdministrationRequest $request, string $id): JsonResponse
    {
        return $this->end($request, $id, MedicationAdministrationStatus::Missed);
    }

    /** The patient did not want the dose. */
    public function refuse(EndMedicationAdministrationRequest $request, string $id): JsonResponse
    {
        return $this->end($request, $id, MedicationAdministrationStatus::Refused);
    }

    public function markInError(EndMedicationAdministrationRequest $request, string $id): JsonResponse
    {
        return $this->end($request, $id, MedicationAdministrationStatus::EnteredInError);
    }

    protected function prescriptionOf(CareRecord $record): Prescription
    {
        /** @var MedicationAdministration $record */
        return $record->item->prescription;
    }

    protected function resource(): string
    {
        return MedicationAdministrationResource::class;
    }

    private function end(EndMedicationAdministrationRequest $request, string $id, MedicationAdministrationStatus $next): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), $next, fn (): array => ['reason_code' => $request->validated('reasonCode')]);
    }
}
