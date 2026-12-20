<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Articles\Controllers;

use App\Modules\ContentManagement\Articles\Actions\CreateArticle;
use App\Modules\ContentManagement\Articles\Enums\ArticlePublicationStatus;
use App\Modules\ContentManagement\Articles\Models\Article;
use App\Modules\ContentManagement\Articles\Policies\ArticlePolicy;
use App\Modules\ContentManagement\Articles\Queries\ArticleQuery;
use App\Modules\ContentManagement\Articles\Requests\StoreArticleRequest;
use App\Modules\ContentManagement\Articles\Requests\UpdateArticleRequest;
use App\Modules\ContentManagement\Articles\Resources\ArticleResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The article records of a workspace: list, read, create, change and their steps. */
final class ArticleController
{
    public function __construct(
        private ArticleQuery $records,
        private ArticlePolicy $policy,
        private CreateArticle $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, ArticleResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreArticleRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add article records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), ArticlePolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'article.create', 'article', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateArticleRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, ArticlePolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'article.update', 'article', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** {id}/publish. */
    public function publish(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $next = ArticlePublicationStatus::Published;
        abort_unless($record->publication_status->canBecome($next), 409, "This cannot be done while it is {$record->publication_status->value}.");
        $record->changeAtVersion($request->integer('version'), ['publication_status' => $next, 'published_at' => now()]);
        $this->audit->record($request, 'article.publish', 'article', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Unpublish: article. */
    public function unpublish(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $next = ArticlePublicationStatus::Draft;
        abort_unless($record->publication_status->canBecome($next), 409, "This cannot be done while it is {$record->publication_status->value}.");
        $record->changeAtVersion($request->integer('version'), ['publication_status' => $next]);
        $this->audit->record($request, 'article.unpublish', 'article', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** {id}/archive: hides the article for good; it is kept for the record. */
    public function archive(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $next = ArticlePublicationStatus::Archived;
        abort_unless($record->publication_status->canBecome($next), 409, "This cannot be done while it is {$record->publication_status->value}.");
        $record->changeAtVersion($request->integer('version'), ['publication_status' => $next]);
        $this->audit->record($request, 'article.archive', 'article', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): Article
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Article $record, int $status = 200): JsonResponse
    {
        return response()->json((new ArticleResource($record))->resolve($request), $status);
    }
}
