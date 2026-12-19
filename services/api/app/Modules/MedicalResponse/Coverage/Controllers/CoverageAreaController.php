<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Coverage\Controllers;

use App\Modules\MedicalResponse\Coverage\Actions\CreateCoverageArea;
use App\Modules\MedicalResponse\Coverage\Models\CoverageArea;
use App\Modules\MedicalResponse\Coverage\Policies\CoverageAreaPolicy;
use App\Modules\MedicalResponse\Coverage\Queries\CoverageAreaQuery;
use App\Modules\MedicalResponse\Coverage\Requests\StoreCoverageAreaRequest;
use App\Modules\MedicalResponse\Coverage\Requests\UpdateCoverageAreaRequest;
use App\Modules\MedicalResponse\Coverage\Resources\CoverageAreaResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The coverage area records of a workspace: list, read, create, change. */
final class CoverageAreaController
{
    public function __construct(
        private CoverageAreaQuery $records,
        private CoverageAreaPolicy $policy,
        private CreateCoverageArea $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, CoverageAreaResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreCoverageAreaRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add coverage area records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), CoverageAreaPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'coverage_area.create', 'coverage_area', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateCoverageAreaRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, CoverageAreaPolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'coverage_area.update', 'coverage_area', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): CoverageArea
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, CoverageArea $record, int $status = 200): JsonResponse
    {
        return response()->json((new CoverageAreaResource($record))->resolve($request), $status);
    }
}
