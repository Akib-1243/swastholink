<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Pages\Controllers;

use App\Modules\ContentManagement\Pages\Actions\CreateContentPage;
use App\Modules\ContentManagement\Pages\Enums\ContentPagePublicationStatus;
use App\Modules\ContentManagement\Pages\Models\ContentPage;
use App\Modules\ContentManagement\Pages\Policies\ContentPagePolicy;
use App\Modules\ContentManagement\Pages\Queries\ContentPageQuery;
use App\Modules\ContentManagement\Pages\Requests\StoreContentPageRequest;
use App\Modules\ContentManagement\Pages\Requests\UpdateContentPageRequest;
use App\Modules\ContentManagement\Pages\Resources\ContentPageResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The content page records of a workspace: list, read, create, change and their steps. */
final class ContentPageController
{
    public function __construct(
        private ContentPageQuery $records,
        private ContentPagePolicy $policy,
        private CreateContentPage $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, ContentPageResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreContentPageRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add content page records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), ContentPagePolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'content_page.create', 'content_page', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateContentPageRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, ContentPagePolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'content_page.update', 'content_page', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** {id}/publish. */
    public function publish(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $next = ContentPagePublicationStatus::Published;
        abort_unless($record->publication_status->canBecome($next), 409, "This cannot be done while it is {$record->publication_status->value}.");
        $record->changeAtVersion($request->integer('version'), ['publication_status' => $next, 'published_at' => now()]);
        $this->audit->record($request, 'content_page.publish', 'content_page', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Unpublish: page. */
    public function unpublish(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $next = ContentPagePublicationStatus::Draft;
        abort_unless($record->publication_status->canBecome($next), 409, "This cannot be done while it is {$record->publication_status->value}.");
        $record->changeAtVersion($request->integer('version'), ['publication_status' => $next]);
        $this->audit->record($request, 'content_page.unpublish', 'content_page', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** {id}/archive: hides the page for good; it is kept for the record. */
    public function archive(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $next = ContentPagePublicationStatus::Archived;
        abort_unless($record->publication_status->canBecome($next), 409, "This cannot be done while it is {$record->publication_status->value}.");
        $record->changeAtVersion($request->integer('version'), ['publication_status' => $next]);
        $this->audit->record($request, 'content_page.archive', 'content_page', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): ContentPage
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, ContentPage $record, int $status = 200): JsonResponse
    {
        return response()->json((new ContentPageResource($record))->resolve($request), $status);
    }
}
