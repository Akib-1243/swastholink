<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalScopes\Controllers;

use App\Modules\HealthcareNetwork\ProfessionalScopes\Actions\CreateProfessionalScope;
use App\Modules\HealthcareNetwork\ProfessionalScopes\Actions\UpdateProfessionalScope;
use App\Modules\HealthcareNetwork\ProfessionalScopes\Enums\ProfessionalScopeStatus;
use App\Modules\HealthcareNetwork\ProfessionalScopes\Enums\ScopeCode;
use App\Modules\HealthcareNetwork\ProfessionalScopes\Models\ProfessionalScope;
use App\Modules\HealthcareNetwork\ProfessionalScopes\Queries\ProfessionalScopeQuery;
use App\Modules\HealthcareNetwork\ProfessionalScopes\Requests\StoreProfessionalScopeRequest;
use App\Modules\HealthcareNetwork\ProfessionalScopes\Requests\UpdateProfessionalScopeRequest;
use App\Modules\HealthcareNetwork\ProfessionalScopes\Resources\ProfessionalScopeResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class ProfessionalScopeController
{
    public function __construct(private ProfessionalScopeQuery $scopes) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'professionalId' => ['sometimes', 'nullable', 'uuid'],
            'scopeCode' => ['sometimes', 'nullable', Rule::enum(ScopeCode::class)],
            'status' => ['sometimes', 'nullable', Rule::enum(ProfessionalScopeStatus::class)],
        ]);

        return Page::response($request, $this->scopes->paginate($request->user(), $filters, Page::size($request)), ProfessionalScopeResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->scopes->visibleTo($request->user())->findOrFail($id));
    }

    public function store(StoreProfessionalScopeRequest $request, CreateProfessionalScope $create): JsonResponse
    {
        return $this->respond($request, $create->handle($request), 201);
    }

    public function update(UpdateProfessionalScopeRequest $request, string $id, UpdateProfessionalScope $update): JsonResponse
    {
        $scope = $this->scopes->visibleTo($request->user())->findOrFail($id);
        $update->handle($request, $scope);

        return $this->respond($request, $scope);
    }

    private function respond(Request $request, ProfessionalScope $scope, int $status = 200): JsonResponse
    {
        return response()->json((new ProfessionalScopeResource($scope->load(['professional', 'specialty'])))->resolve($request), $status);
    }
}
