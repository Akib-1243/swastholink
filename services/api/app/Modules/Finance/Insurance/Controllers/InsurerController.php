<?php

declare(strict_types=1);

namespace App\Modules\Finance\Insurance\Controllers;

use App\Modules\Finance\Insurance\Actions\CreateInsurer;
use App\Modules\Finance\Insurance\Models\Insurer;
use App\Modules\Finance\Insurance\Policies\InsurerPolicy;
use App\Modules\Finance\Insurance\Queries\InsurerQuery;
use App\Modules\Finance\Insurance\Requests\StoreInsurerRequest;
use App\Modules\Finance\Insurance\Requests\UpdateInsurerRequest;
use App\Modules\Finance\Insurance\Resources\InsurerResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The insurer records of a workspace: list, read, create, change. */
final class InsurerController
{
    public function __construct(
        private InsurerQuery $records,
        private InsurerPolicy $policy,
        private CreateInsurer $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, InsurerResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreInsurerRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add insurer records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), InsurerPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'insurer.create', 'insurer', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateInsurerRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, InsurerPolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'insurer.update', 'insurer', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): Insurer
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Insurer $record, int $status = 200): JsonResponse
    {
        return response()->json((new InsurerResource($record))->resolve($request), $status);
    }
}
