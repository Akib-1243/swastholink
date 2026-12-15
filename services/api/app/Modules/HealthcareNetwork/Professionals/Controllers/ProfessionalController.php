<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Controllers;

use App\Modules\HealthcareNetwork\Professionals\Actions\CreateProfessionalProfile;
use App\Modules\HealthcareNetwork\Professionals\Actions\UpdateProfessionalProfile;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\HealthcareNetwork\Professionals\Queries\VerifiedProfessionalQuery;
use App\Modules\HealthcareNetwork\Professionals\Requests\StoreProfessionalProfileRequest;
use App\Modules\HealthcareNetwork\Professionals\Requests\UpdateProfessionalProfileRequest;
use App\Modules\HealthcareNetwork\Professionals\Resources\ProfessionalResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class ProfessionalController
{
    public function __construct(private VerifiedProfessionalQuery $professionals, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'professionCode' => ['sometimes', 'nullable', Rule::in(Professional::PROFESSIONS)],
            'specialtyId' => ['sometimes', 'nullable', 'uuid'],
        ]);

        return Page::response($request, $this->professionals->paginate($request->user(), $filters, Page::size($request)), ProfessionalResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->profile($request, $id);
    }

    public function store(StoreProfessionalProfileRequest $request, CreateProfessionalProfile $create): JsonResponse
    {
        /** @var array{publicName: string, professionCode: string, specialtyIds?: list<string>} $data */
        $data = $request->validated();
        $created = $create->handle($request->user(), $data['publicName'], $data['professionCode'], $data['specialtyIds'] ?? []);
        $id = $created['professional']->id;
        $this->audit->record($request, 'professional.create', 'professional', $id, workspaceId: $created['workspace']->id);

        return $this->profile($request, $id, 201);
    }

    public function update(UpdateProfessionalProfileRequest $request, string $id, UpdateProfessionalProfile $update): JsonResponse
    {
        /** @var array{publicName?: string, professionCode?: string, specialtyIds?: list<string>} $data */
        $data = $request->safe()->except('version');
        $update->handle(Professional::query()->whereKey($id)->sole(), $request->integer('version'), $data);
        $this->audit->record($request, 'professional.update', 'professional', $id);

        return $this->profile($request, $id);
    }

    private function profile(Request $request, string $id, int $status = 200): JsonResponse
    {
        $professional = $this->professionals->visibleTo($request->user())->findOrFail($id);

        return response()->json((new ProfessionalResource($professional))->resolve($request), $status);
    }
}
