<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalScopes\Actions;

use App\Modules\HealthcareNetwork\ProfessionalScopes\Enums\ProfessionalScopeStatus;
use App\Modules\HealthcareNetwork\ProfessionalScopes\Models\ProfessionalScope;
use App\Modules\HealthcareNetwork\ProfessionalScopes\Requests\StoreProfessionalScopeRequest;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;

/** Asks for a scope. It allows nothing until a reviewer approves it. Call inside a transaction. */
final class CreateProfessionalScope
{
    public function __construct(private AuditService $audit) {}

    public function handle(StoreProfessionalScopeRequest $request): ProfessionalScope
    {
        /** @var User $actor */
        $actor = $request->user();
        // Locking the profile makes a repeated request see the first one.
        $professional = $actor->professional()->lockForUpdate()->firstOrFail();
        $scopes = ProfessionalScope::query()->where('professional_id', $professional->id)
            ->where('scope_code', $request->validated('scopeCode'))->where('specialty_id', $request->validated('specialtyId'));
        (clone $scopes)->where('status', ProfessionalScopeStatus::Approved)->where('valid_until', '<=', now())
            ->update(['status' => ProfessionalScopeStatus::Expired]);
        abort_if($scopes->whereIn('status', [ProfessionalScopeStatus::Requested, ProfessionalScopeStatus::Approved])->exists(), 409,
            'You already have this scope or are waiting for a decision.');

        $scope = ProfessionalScope::query()->create([
            'professional_id' => $professional->id,
            'specialty_id' => $request->validated('specialtyId'),
            'scope_code' => $request->validated('scopeCode'),
        ]);
        $this->audit->record($request, 'professional_scope.request', 'professional_scope', $scope->id);

        return $scope;
    }
}
