<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Responders\Controllers;

use App\Modules\MedicalResponse\Responders\Actions\CreateResponder;
use App\Modules\MedicalResponse\Responders\Models\Responder;
use App\Modules\MedicalResponse\Responders\Policies\ResponderPolicy;
use App\Modules\MedicalResponse\Responders\Queries\ResponderQuery;
use App\Modules\MedicalResponse\Responders\Requests\StoreResponderRequest;
use App\Modules\MedicalResponse\Responders\Requests\UpdateResponderRequest;
use App\Modules\MedicalResponse\Responders\Resources\ResponderResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The responder records of a workspace: list, read, create, change. */
final class ResponderController
{
    public function __construct(
        private ResponderQuery $records,
        private ResponderPolicy $policy,
        private CreateResponder $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, ResponderResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreResponderRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add responder records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), ResponderPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'responder.create', 'responder', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateResponderRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, ResponderPolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'responder.update', 'responder', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): Responder
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Responder $record, int $status = 200): JsonResponse
    {
        return response()->json((new ResponderResource($record))->resolve($request), $status);
    }
}
