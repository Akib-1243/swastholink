<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\SEO\Controllers;

use App\Modules\ContentManagement\SEO\Actions\CreateSeoMetadata;
use App\Modules\ContentManagement\SEO\Models\SeoMetadata;
use App\Modules\ContentManagement\SEO\Policies\SeoMetadataPolicy;
use App\Modules\ContentManagement\SEO\Queries\SeoMetadataQuery;
use App\Modules\ContentManagement\SEO\Requests\StoreSeoMetadataRequest;
use App\Modules\ContentManagement\SEO\Requests\UpdateSeoMetadataRequest;
use App\Modules\ContentManagement\SEO\Resources\SeoMetadataResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The seo metadata records of a workspace: list, read, create, change. */
final class SeoMetadataController
{
    public function __construct(
        private SeoMetadataQuery $records,
        private SeoMetadataPolicy $policy,
        private CreateSeoMetadata $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, SeoMetadataResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreSeoMetadataRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add seo metadata records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), SeoMetadataPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'seo_metadata.create', 'seo_metadata', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateSeoMetadataRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, SeoMetadataPolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'seo_metadata.update', 'seo_metadata', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): SeoMetadata
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, SeoMetadata $record, int $status = 200): JsonResponse
    {
        return response()->json((new SeoMetadataResource($record))->resolve($request), $status);
    }
}
