<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Controllers;

use App\Modules\HealthcareNetwork\Professionals\Actions\CreateProfessionalProfile;
use App\Modules\HealthcareNetwork\Professionals\Actions\UpdateProfessionalProfile;
use App\Modules\HealthcareNetwork\Professionals\Actions\UpdateProfessionalStatus;
use App\Modules\HealthcareNetwork\Professionals\Enums\ProfessionalStatus;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\HealthcareNetwork\Professionals\Queries\VerifiedProfessionalQuery;
use App\Modules\HealthcareNetwork\Professionals\Requests\StoreProfessionalProfileRequest;
use App\Modules\HealthcareNetwork\Professionals\Requests\UpdateProfessionalProfileRequest;
use App\Modules\HealthcareNetwork\Professionals\Resources\ProfessionalResource;
use App\Modules\Platform\Audit\Enums\AuditAction;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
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
            'mine' => ['sometimes', 'in:true,false,1,0'],
        ]);
        $filters['mine'] = $request->boolean('mine');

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
        /** @var array<string, mixed> $data */
        $data = $request->safe()->except('version');
        $update->handle(Professional::query()->whereKey($id)->sole(), $request->integer('version'), $data);
        $this->audit->record($request, 'professional.update', 'professional', $id);

        return $this->profile($request, $id);
    }

    /**
     * Platform reviewers take a profile off the public site (`suspend`) or put it back
     * (`restore`). A restored profile is public again only while a credential is valid.
     */
    public function transition(Request $request, string $id, UpdateProfessionalStatus $status, CapabilityResolver $capabilities): JsonResponse
    {
        abort_unless($capabilities->hasPlatformCapability($request->user(), 'verification.review'), 403);
        $data = $request->validate([
            'version' => ['required', 'integer', 'min:1'],
            'reasonCode' => ['required', Rule::in(AuditService::GOVERNANCE)],
        ]);
        $professional = Professional::query()->lockForUpdate()->findOrFail($id);
        $suspending = $request->routeIs('professionals.suspend');
        if ($suspending) {
            abort_if($professional->publication_status === ProfessionalStatus::Suspended->value, 409, 'This profile is already suspended.');
            $professional->changeAtVersion($data['version'], ['publication_status' => ProfessionalStatus::Suspended->value]);
        } else {
            abort_unless($professional->publication_status === ProfessionalStatus::Suspended->value, 409, 'Only a suspended profile can be restored.');
            $professional->changeAtVersion($data['version'], ['publication_status' => ProfessionalStatus::Draft->value]);
            $status->handle($professional->refresh());
        }
        $action = $suspending
            ? AuditAction::ProfessionalSuspend->value
            : AuditAction::ProfessionalRestore->value;
        $this->audit->record($request, $action, 'professional', $id, reasonCode: $data['reasonCode']);

        return $this->profile($request, $id);
    }

    private function profile(Request $request, string $id, int $status = 200): JsonResponse
    {
        $professional = $this->professionals->visibleTo($request->user())->findOrFail($id);

        return response()->json((new ProfessionalResource($professional))->resolve($request), $status);
    }
}
