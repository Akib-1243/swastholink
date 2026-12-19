<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\FeaturedContent\Controllers;

use App\Modules\ContentManagement\FeaturedContent\Actions\CreateFeaturedContent;
use App\Modules\ContentManagement\FeaturedContent\Models\FeaturedContent;
use App\Modules\ContentManagement\FeaturedContent\Policies\FeaturedContentPolicy;
use App\Modules\ContentManagement\FeaturedContent\Queries\FeaturedContentQuery;
use App\Modules\ContentManagement\FeaturedContent\Requests\StoreFeaturedContentRequest;
use App\Modules\ContentManagement\FeaturedContent\Requests\UpdateFeaturedContentRequest;
use App\Modules\ContentManagement\FeaturedContent\Resources\FeaturedContentResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The featured content records of a workspace: list, read, create, change. */
final class FeaturedContentController
{
    public function __construct(
        private FeaturedContentQuery $records,
        private FeaturedContentPolicy $policy,
        private CreateFeaturedContent $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, FeaturedContentResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreFeaturedContentRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add featured content records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), FeaturedContentPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'featured_content.create', 'featured_content', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateFeaturedContentRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, FeaturedContentPolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'featured_content.update', 'featured_content', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): FeaturedContent
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, FeaturedContent $record, int $status = 200): JsonResponse
    {
        return response()->json((new FeaturedContentResource($record))->resolve($request), $status);
    }
}
