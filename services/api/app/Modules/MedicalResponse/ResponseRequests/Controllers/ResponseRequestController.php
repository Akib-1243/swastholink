<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseRequests\Controllers;

use App\Modules\MedicalResponse\ResponseRequests\Actions\CreateResponseRequest;
use App\Modules\MedicalResponse\ResponseRequests\Enums\ResponseRequestStatus;
use App\Modules\MedicalResponse\ResponseRequests\Models\ResponseRequest;
use App\Modules\MedicalResponse\ResponseRequests\Policies\ResponseRequestPolicy;
use App\Modules\MedicalResponse\ResponseRequests\Queries\ResponseRequestQuery;
use App\Modules\MedicalResponse\ResponseRequests\Requests\StoreResponseRequestRequest;
use App\Modules\MedicalResponse\ResponseRequests\Resources\ResponseRequestResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The response request records of a workspace: list, read, create and their steps. */
final class ResponseRequestController
{
    public function __construct(
        private ResponseRequestQuery $records,
        private ResponseRequestPolicy $policy,
        private CreateResponseRequest $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));
        foreach ($page->items() as $record) {
            $this->audit->record($request, 'response_request.read', 'response_request', $record->id);
        }

        return Page::response($request, $page, ResponseRequestResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $this->audit->record($request, 'response_request.read', 'response_request', $record->id);

        return $this->respond($request, $record);
    }

    public function store(StoreResponseRequestRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add response request records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), ResponseRequestPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'response_request.create', 'response_request', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** {id}/cancel. */
    public function cancel(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ResponseRequestStatus::Cancelled, fn (): array => ['cancelled_at' => now()]);
        $this->audit->record($request, 'response_request.cancel', 'response_request', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Accept: response request. */
    public function accept(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ResponseRequestStatus::Accepted);
        $this->audit->record($request, 'response_request.accept', 'response_request', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Decline: response request. */
    public function decline(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ResponseRequestStatus::Declined);
        $this->audit->record($request, 'response_request.decline', 'response_request', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): ResponseRequest
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, ResponseRequest $record, int $status = 200): JsonResponse
    {
        return response()->json((new ResponseRequestResource($record))->resolve($request), $status);
    }
}
