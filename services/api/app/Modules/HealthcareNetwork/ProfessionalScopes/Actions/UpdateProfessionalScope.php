<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalScopes\Actions;

use App\Modules\HealthcareNetwork\ProfessionalScopes\Enums\ProfessionalScopeStatus;
use App\Modules\HealthcareNetwork\ProfessionalScopes\Models\ProfessionalScope;
use App\Modules\HealthcareNetwork\ProfessionalScopes\Policies\ProfessionalScopePolicy;
use App\Modules\HealthcareNetwork\ProfessionalScopes\Requests\UpdateProfessionalScopeRequest;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Timestamp;

/** Call inside a transaction. */
final class UpdateProfessionalScope
{
    public function __construct(private ProfessionalScopePolicy $policy, private AuditService $audit) {}

    public function handle(UpdateProfessionalScopeRequest $request, ProfessionalScope $scope): void
    {
        $request->validated('status') === ProfessionalScopeStatus::Approved->value
            ? $this->approve($request, $scope) : $this->revoke($request, $scope);
    }

    private function approve(UpdateProfessionalScopeRequest $request, ProfessionalScope $scope): void
    {
        /** @var User $actor */
        $actor = $request->user();
        abort_unless($this->policy->decide($actor, $scope), 403, 'Only another person, who reviews verifications, can approve a scope.');
        abort_unless($scope->status === ProfessionalScopeStatus::Requested, 409, 'This scope has already been decided.');
        abort_unless($scope->professional?->credentials()->valid()->exists() === true, 409,
            'This professional has no verified licence at the moment.');

        $scope->changeAtVersion($request->integer('version'), [
            'status' => ProfessionalScopeStatus::Approved, 'approved_by' => $actor->id, 'valid_until' => Timestamp::from($request, 'validUntil'),
        ]);
        $this->audit->record($request, 'professional_scope.approve', 'professional_scope', $scope->id);
    }

    /** A reviewer refuses or withdraws a scope; the professional may also give it up. */
    private function revoke(UpdateProfessionalScopeRequest $request, ProfessionalScope $scope): void
    {
        /** @var User $actor */
        $actor = $request->user();
        abort_unless($this->policy->owns($actor, $scope) || $this->policy->review($actor), 403);
        abort_unless(in_array($scope->currentStatus(), [ProfessionalScopeStatus::Requested, ProfessionalScopeStatus::Approved], true), 409,
            'This scope is already over.');

        $scope->changeAtVersion($request->integer('version'), ['status' => ProfessionalScopeStatus::Revoked]);
        $this->audit->record($request, 'professional_scope.revoke', 'professional_scope', $scope->id);
    }
}
