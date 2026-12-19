<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ExternalOrganizations\Controllers;

use App\Modules\Interoperability\ExternalOrganizations\Actions\CreateExternalOrganization;
use App\Modules\Interoperability\ExternalOrganizations\Models\ExternalOrganization;
use App\Modules\Interoperability\ExternalOrganizations\Policies\ExternalOrganizationPolicy;
use App\Modules\Interoperability\ExternalOrganizations\Queries\ExternalOrganizationQuery;
use App\Modules\Interoperability\ExternalOrganizations\Requests\StoreExternalOrganizationRequest;
use App\Modules\Interoperability\ExternalOrganizations\Requests\UpdateExternalOrganizationRequest;
use App\Modules\Interoperability\ExternalOrganizations\Resources\ExternalOrganizationResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The external organization records of a workspace: list, read, create, change. */
final class ExternalOrganizationController
{
    public function __construct(
        private ExternalOrganizationQuery $records,
        private ExternalOrganizationPolicy $policy,
        private CreateExternalOrganization $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, ExternalOrganizationResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreExternalOrganizationRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add external organization records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), ExternalOrganizationPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'external_organization.create', 'external_organization', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateExternalOrganizationRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, ExternalOrganizationPolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'external_organization.update', 'external_organization', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): ExternalOrganization
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, ExternalOrganization $record, int $status = 200): JsonResponse
    {
        return response()->json((new ExternalOrganizationResource($record))->resolve($request), $status);
    }
}
