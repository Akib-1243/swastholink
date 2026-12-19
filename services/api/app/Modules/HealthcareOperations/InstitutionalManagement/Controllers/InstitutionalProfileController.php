<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\InstitutionalManagement\Controllers;

use App\Modules\HealthcareOperations\InstitutionalManagement\Actions\CreateInstitutionalProfile;
use App\Modules\HealthcareOperations\InstitutionalManagement\Models\InstitutionalProfile;
use App\Modules\HealthcareOperations\InstitutionalManagement\Policies\InstitutionalProfilePolicy;
use App\Modules\HealthcareOperations\InstitutionalManagement\Queries\InstitutionalProfileQuery;
use App\Modules\HealthcareOperations\InstitutionalManagement\Requests\StoreInstitutionalProfileRequest;
use App\Modules\HealthcareOperations\InstitutionalManagement\Requests\UpdateInstitutionalProfileRequest;
use App\Modules\HealthcareOperations\InstitutionalManagement\Resources\InstitutionalProfileResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The institutional profile records of a workspace: list, read, create, change. */
final class InstitutionalProfileController
{
    public function __construct(
        private InstitutionalProfileQuery $records,
        private InstitutionalProfilePolicy $policy,
        private CreateInstitutionalProfile $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, InstitutionalProfileResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreInstitutionalProfileRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add institutional profile records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), InstitutionalProfilePolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'institutional_profile.create', 'institutional_profile', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateInstitutionalProfileRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, InstitutionalProfilePolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'institutional_profile.update', 'institutional_profile', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): InstitutionalProfile
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, InstitutionalProfile $record, int $status = 200): JsonResponse
    {
        return response()->json((new InstitutionalProfileResource($record))->resolve($request), $status);
    }
}
