<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalPractice\Actions;

use App\Modules\HealthcareNetwork\ProfessionalPractice\Enums\AffiliationStatus;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Models\ProfessionalAffiliation;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Policies\ProfessionalPracticePolicy;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Requests\UpdateProfessionalPracticeRequest;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Services\PracticePlaceService;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

/** Call inside a transaction. */
final class UpdateProfessionalPractice
{
    public function __construct(
        private ProfessionalPracticePolicy $policy,
        private PracticePlaceService $places,
        private AuditService $audit,
    ) {}

    public function handle(UpdateProfessionalPracticeRequest $request, ProfessionalAffiliation $affiliation): void
    {
        /** @var User $actor */
        $actor = $request->user();
        // The same row a new request locks, so two records for one place cannot appear.
        Professional::query()->whereKey($affiliation->professional_id)->lockForUpdate()->first();
        $affiliation->refresh();
        abort_if($affiliation->status === AffiliationStatus::Ended, 409, 'This place of work has already ended.');
        $manages = $this->policy->manage($actor, $affiliation);
        $status = AffiliationStatus::tryFrom((string) $request->validated('status'));
        $changes = $request->columns();

        if ($status === AffiliationStatus::Active) {
            abort_unless($manages, 403, 'Only the workspace can confirm a place of work.');
            abort_unless($affiliation->status === AffiliationStatus::Requested, 409, 'This place of work is already confirmed.');
        }
        // After the workspace has confirmed, the professional can only end it.
        abort_unless($manages || $changes === [] || $affiliation->status === AffiliationStatus::Requested, 403,
            'Ask the workspace to change a confirmed place of work.');

        $this->checkDetails($affiliation, $changes);
        $changes = $status === null ? $changes : [...$changes, 'status' => $status];
        if ($status === AffiliationStatus::Ended) {
            $changes['ends_on'] = $this->endDate($affiliation, $changes);
        }
        $affiliation->changeAtVersion($request->integer('version'), $changes);

        match ($status) {
            AffiliationStatus::Active => $this->audit->record($request, 'professional_affiliation.activate', 'professional_affiliation', $affiliation->id, workspaceId: $affiliation->workspace_id),
            AffiliationStatus::Ended => $this->audit->record($request, 'professional_affiliation.end', 'professional_affiliation', $affiliation->id, workspaceId: $affiliation->workspace_id),
            default => $this->audit->record($request, 'professional_affiliation.update', 'professional_affiliation', $affiliation->id, workspaceId: $affiliation->workspace_id),
        };
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    private function checkDetails(ProfessionalAffiliation $affiliation, array $changes): void
    {
        $after = (clone $affiliation)->fill($changes);
        if ($after->isDirty(['facility_id', 'department_id'])) {
            $this->places->check($after->workspace_id, $after->facility_id, $after->department_id);
            abort_if($this->places->isTaken($after->professional_id, $after->workspace_id, $after->facility_id, $after->id), 409,
                'This place of work is already listed.');
        }
        if ($after->starts_on !== null && $after->ends_on?->lt($after->starts_on)) {
            throw ValidationException::withMessages(['endsOn' => ['The end date must not be before the start date.']]);
        }
    }

    /**
     * Today, or the given date, but never before the start.
     *
     * @param  array<string, mixed>  $changes
     */
    private function endDate(ProfessionalAffiliation $affiliation, array $changes): Carbon
    {
        $after = (clone $affiliation)->fill($changes);
        $end = $after->ends_on?->lt(today()) ? $after->ends_on : today();

        return $after->starts_on?->gt($end) ? $after->starts_on : $end;
    }
}
