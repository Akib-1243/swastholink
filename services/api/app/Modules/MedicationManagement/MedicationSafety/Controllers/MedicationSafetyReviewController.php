<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationSafety\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\MedicationManagement\MedicationSafety\Actions\CreateMedicationSafetyReview;
use App\Modules\MedicationManagement\MedicationSafety\Enums\SafetyReviewStatus;
use App\Modules\MedicationManagement\MedicationSafety\Models\MedicationSafetyReview;
use App\Modules\MedicationManagement\MedicationSafety\Queries\MedicationSafetyReviewQuery;
use App\Modules\MedicationManagement\MedicationSafety\Requests\OverrideSafetyReviewRequest;
use App\Modules\MedicationManagement\MedicationSafety\Requests\StoreMedicationSafetyReviewRequest;
use App\Modules\MedicationManagement\MedicationSafety\Resources\MedicationSafetyReviewResource;
use App\Modules\MedicationManagement\Prescriptions\Controllers\PrescriptionWorkController;
use App\Modules\MedicationManagement\Prescriptions\Models\Prescription;
use App\Modules\MedicationManagement\Prescriptions\Services\PrescriptionAccess;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class MedicationSafetyReviewController extends PrescriptionWorkController
{
    public function __construct(MedicationSafetyReviewQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit, PrescriptionAccess $prescriptions)
    {
        parent::__construct($records, $access, $change, $audit, $prescriptions);
    }

    public function store(StoreMedicationSafetyReviewRequest $request, CreateMedicationSafetyReview $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    /** The prescriber agrees with the alert. Cancelling or correcting the prescription is a separate step. */
    public function accept(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), SafetyReviewStatus::Accepted, fn (): array => $this->reviewed($request));
    }

    /** The prescriber keeps the prescription as it is, and says why. */
    public function override(OverrideSafetyReviewRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), SafetyReviewStatus::Overridden,
            fn (): array => [...$this->reviewed($request), 'override_reason' => $request->validated('overrideReason')]);
    }

    protected function prescriptionOf(CareRecord $record): Prescription
    {
        /** @var MedicationSafetyReview $record */
        return $record->prescription;
    }

    protected function resource(): string
    {
        return MedicationSafetyReviewResource::class;
    }

    /**
     * @return array<string, mixed>
     */
    private function reviewed(Request $request): array
    {
        return ['reviewer_id' => $this->user($request)->id, 'reviewed_at' => now()];
    }
}
