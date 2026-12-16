<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalPractice\Controllers;

use App\Modules\HealthcareNetwork\ProfessionalPractice\Actions\CreateProfessionalPractice;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Actions\UpdateProfessionalPractice;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Enums\AffiliationStatus;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Models\ProfessionalAffiliation;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Queries\ProfessionalPracticeQuery;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Requests\StoreProfessionalPracticeRequest;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Requests\UpdateProfessionalPracticeRequest;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Resources\ProfessionalPracticeResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class ProfessionalPracticeController
{
    public function __construct(private ProfessionalPracticeQuery $affiliations) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'professionalId' => ['sometimes', 'nullable', 'uuid'],
            'facilityId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(AffiliationStatus::class)],
        ]);

        return Page::response($request, $this->affiliations->paginate($request->user(), $filters, Page::size($request)), ProfessionalPracticeResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->affiliations->visibleTo($request->user())->findOrFail($id));
    }

    public function store(StoreProfessionalPracticeRequest $request, CreateProfessionalPractice $create): JsonResponse
    {
        return $this->respond($request, $create->handle($request), 201);
    }

    public function update(UpdateProfessionalPracticeRequest $request, string $id, UpdateProfessionalPractice $update): JsonResponse
    {
        $affiliation = $this->affiliations->visibleTo($request->user())->findOrFail($id);
        $update->handle($request, $affiliation);

        return $this->respond($request, $affiliation);
    }

    private function respond(Request $request, ProfessionalAffiliation $affiliation, int $status = 200): JsonResponse
    {
        return response()->json((new ProfessionalPracticeResource($affiliation->load(ProfessionalPracticeQuery::DETAILS)))->resolve($request), $status);
    }
}
