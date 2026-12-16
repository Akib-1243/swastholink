<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Refills\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;
use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\MedicationManagement\Prescriptions\Controllers\PrescriptionWorkController;
use App\Modules\MedicationManagement\Prescriptions\Models\Prescription;
use App\Modules\MedicationManagement\Prescriptions\Services\PrescriptionAccess;
use App\Modules\MedicationManagement\Refills\Actions\CreateRefillRequest;
use App\Modules\MedicationManagement\Refills\Enums\RefillRequestStatus;
use App\Modules\MedicationManagement\Refills\Models\RefillRequest;
use App\Modules\MedicationManagement\Refills\Queries\RefillRequestQuery;
use App\Modules\MedicationManagement\Refills\Requests\DeclineRefillRequestRequest;
use App\Modules\MedicationManagement\Refills\Requests\StoreRefillRequestRequest;
use App\Modules\MedicationManagement\Refills\Resources\RefillRequestResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class RefillRequestController extends PrescriptionWorkController
{
    public function __construct(RefillRequestQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit, PrescriptionAccess $prescriptions)
    {
        parent::__construct($records, $access, $change, $audit, $prescriptions);
    }

    public function store(StoreRefillRequestRequest $request, CreateRefillRequest $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    public function approve(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        $refill = $this->find($request, $id);

        return $this->move($request, $refill, RefillRequestStatus::Approved, function () use ($request, $refill): array {
            $this->prescriptions->lockUsable($this->prescriptionOf($refill));

            return $this->answered($request);
        });
    }

    public function decline(DeclineRefillRequestRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), RefillRequestStatus::Declined,
            fn (): array => [...$this->answered($request), 'reason_code' => $request->validated('reasonCode')]);
    }

    public function cancel(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), RefillRequestStatus::Cancelled);
    }

    /** The person who asked cancels. The prescriber's workspace answers. */
    protected function authorizeStep(User $user, CareRecord $record, CareStatus $next): void
    {
        /** @var RefillRequest $record */
        if ($next === RefillRequestStatus::Cancelled) {
            abort_unless($record->requested_by === $user->id, 403, 'Only the person who asked can cancel this request.');

            return;
        }
        parent::authorizeStep($user, $record, $next);
    }

    protected function prescriptionOf(CareRecord $record): Prescription
    {
        /** @var RefillRequest $record */
        return $record->item->prescription;
    }

    protected function resource(): string
    {
        return RefillRequestResource::class;
    }

    /**
     * @return array<string, mixed>
     */
    private function answered(Request $request): array
    {
        return ['answered_by' => $this->user($request)->id, 'answered_at' => now()];
    }
}
