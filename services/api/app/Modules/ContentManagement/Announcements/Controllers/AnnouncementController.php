<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Announcements\Controllers;

use App\Modules\ContentManagement\Announcements\Actions\CreateAnnouncement;
use App\Modules\ContentManagement\Announcements\Enums\AnnouncementStatus;
use App\Modules\ContentManagement\Announcements\Models\Announcement;
use App\Modules\ContentManagement\Announcements\Policies\AnnouncementPolicy;
use App\Modules\ContentManagement\Announcements\Queries\AnnouncementQuery;
use App\Modules\ContentManagement\Announcements\Requests\StoreAnnouncementRequest;
use App\Modules\ContentManagement\Announcements\Requests\UpdateAnnouncementRequest;
use App\Modules\ContentManagement\Announcements\Resources\AnnouncementResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The announcement records of a workspace: list, read, create, change and their steps. */
final class AnnouncementController
{
    public function __construct(
        private AnnouncementQuery $records,
        private AnnouncementPolicy $policy,
        private CreateAnnouncement $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, AnnouncementResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreAnnouncementRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add announcement records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), AnnouncementPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'announcement.create', 'announcement', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateAnnouncementRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, AnnouncementPolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'announcement.update', 'announcement', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh());
    }

    /** {id}/publish. */
    public function publish(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), AnnouncementStatus::Published);
        $this->audit->record($request, 'announcement.publish', 'announcement', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh());
    }

    /** Archive: announcement. */
    public function archive(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), AnnouncementStatus::Archived);
        $this->audit->record($request, 'announcement.archive', 'announcement', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): Announcement
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Announcement $record, int $status = 200): JsonResponse
    {
        return response()->json((new AnnouncementResource($record))->resolve($request), $status);
    }
}
