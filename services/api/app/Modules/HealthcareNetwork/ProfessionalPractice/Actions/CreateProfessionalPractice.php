<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalPractice\Actions;

use App\Modules\HealthcareNetwork\ProfessionalPractice\Models\ProfessionalAffiliation;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Requests\StoreProfessionalPracticeRequest;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Services\PracticePlaceService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;

/** The professional asks; the workspace still has to confirm. Call inside a transaction. */
final class CreateProfessionalPractice
{
    public function __construct(private PracticePlaceService $places, private AuditService $audit) {}

    public function handle(StoreProfessionalPracticeRequest $request): ProfessionalAffiliation
    {
        /** @var User $actor */
        $actor = $request->user();
        // Locking the profile makes a repeated request see the first one.
        $professional = $actor->professional()->lockForUpdate()->firstOrFail();
        $workspaceId = (string) $request->validated('workspaceId');
        $facilityId = $request->validated('facilityId');
        $this->places->check($workspaceId, $facilityId, $request->validated('departmentId'));
        abort_if($this->places->isTaken($professional->id, $workspaceId, $facilityId), 409, 'You already listed this place of work.');

        $affiliation = ProfessionalAffiliation::query()->create([
            'professional_id' => $professional->id,
            'workspace_id' => $workspaceId,
            'facility_id' => $facilityId,
            'department_id' => $request->validated('departmentId'),
            'affiliation_type' => $request->validated('affiliationType'),
            'starts_on' => $request->validated('startsOn'),
            'ends_on' => $request->validated('endsOn'),
        ]);
        $this->audit->record($request, 'professional_affiliation.request', 'professional_affiliation', $affiliation->id, workspaceId: $workspaceId);

        return $affiliation;
    }
}
