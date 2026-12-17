<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationDispensing\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;
use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\MedicationManagement\MedicationDispensing\Actions\CreateMedicationDispense;
use App\Modules\MedicationManagement\MedicationDispensing\Enums\MedicationDispenseStatus;
use App\Modules\MedicationManagement\MedicationDispensing\Models\MedicationDispense;
use App\Modules\MedicationManagement\MedicationDispensing\Policies\MedicationDispensePolicy;
use App\Modules\MedicationManagement\MedicationDispensing\Queries\MedicationDispenseQuery;
use App\Modules\MedicationManagement\MedicationDispensing\Requests\StoreMedicationDispenseRequest;
use App\Modules\MedicationManagement\MedicationDispensing\Resources\MedicationDispenseResource;
use App\Modules\MedicationManagement\MedicationDispensing\Services\DispensedStock;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;

final class MedicationDispenseController extends CareRecordController
{
    public function __construct(MedicationDispenseQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit, private MedicationDispensePolicy $policy)
    {
        parent::__construct($records, $access, $change, $audit);
    }

    public function store(StoreMedicationDispenseRequest $request, CreateMedicationDispense $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    /** The patient brought it back. The amount may be dispensed again, but this medicine is not sold again, so stock stays the same. */
    public function return(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), MedicationDispenseStatus::Returned);
    }

    /** It never happened, or it was written down wrongly. Medicine taken from stock goes back. */
    public function markInError(ChangeCareStatusRequest $request, string $id, DispensedStock $stock): JsonResponse
    {
        /** @var MedicationDispense $dispense */
        $dispense = $this->find($request, $id);

        return $this->move($request, $dispense, MedicationDispenseStatus::EnteredInError, function () use ($stock, $dispense, $request): array {
            $stock->putBack($dispense, $this->user($request));

            return [];
        });
    }

    /** Only the workspace that handed it out. */
    protected function authorizeStep(User $user, CareRecord $record, CareStatus $next): void
    {
        /** @var MedicationDispense $record */
        abort_unless($this->policy->dispense($user, $record->patient_id, $record->workspace_id, $record->item?->prescription->record_id), 403,
            'Only the workspace that dispensed this can change it.');
    }

    protected function resource(): string
    {
        return MedicationDispenseResource::class;
    }
}
