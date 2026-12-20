<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Pages\Controllers;

use App\Modules\ContentManagement\Pages\Actions\CreateJobOpening;
use App\Modules\ContentManagement\Pages\Enums\JobOpeningPublicationStatus;
use App\Modules\ContentManagement\Pages\Models\JobOpening;
use App\Modules\ContentManagement\Pages\Policies\JobOpeningPolicy;
use App\Modules\ContentManagement\Pages\Queries\JobOpeningQuery;
use App\Modules\ContentManagement\Pages\Requests\StoreJobOpeningRequest;
use App\Modules\ContentManagement\Pages\Requests\UpdateJobOpeningRequest;
use App\Modules\ContentManagement\Pages\Resources\JobOpeningResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The job opening records of a workspace: list, read, create, change. */
final class JobOpeningController
{
    public function __construct(
        private JobOpeningQuery $records,
        private JobOpeningPolicy $policy,
        private CreateJobOpening $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, JobOpeningResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreJobOpeningRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add job opening records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), JobOpeningPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'job_opening.create', 'job_opening', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateJobOpeningRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, JobOpeningPolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'job_opening.update', 'job_opening', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** {id}/publish: shows the opening on the careers page. */
    public function publish(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $next = JobOpeningPublicationStatus::Published;
        abort_unless($record->publication_status->canBecome($next), 409, "This cannot be done while it is {$record->publication_status->value}.");
        $record->changeAtVersion($request->integer('version'), ['publication_status' => $next]);
        $this->audit->record($request, 'job_opening.publish', 'job_opening', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** {id}/close: takes the opening off the careers page for good. */
    public function close(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $next = JobOpeningPublicationStatus::Closed;
        abort_unless($record->publication_status->canBecome($next), 409, "This cannot be done while it is {$record->publication_status->value}.");
        $record->changeAtVersion($request->integer('version'), ['publication_status' => $next]);
        $this->audit->record($request, 'job_opening.close', 'job_opening', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): JobOpening
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, JobOpening $record, int $status = 200): JsonResponse
    {
        return response()->json((new JobOpeningResource($record))->resolve($request), $status);
    }
}
