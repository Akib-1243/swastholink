<?php

declare(strict_types=1);

namespace App\Modules\Governance\Assurance\Controllers;

use App\Modules\Governance\Assurance\Actions\CreateAssuranceReview;
use App\Modules\Governance\Assurance\Models\AssuranceReview;
use App\Modules\Governance\Assurance\Policies\AssuranceReviewPolicy;
use App\Modules\Governance\Assurance\Queries\AssuranceReviewQuery;
use App\Modules\Governance\Assurance\Requests\StoreAssuranceReviewRequest;
use App\Modules\Governance\Assurance\Resources\AssuranceReviewResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The assurance review records of a workspace: list, read, create. */
final class AssuranceReviewController
{
    public function __construct(
        private AssuranceReviewQuery $records,
        private AssuranceReviewPolicy $policy,
        private CreateAssuranceReview $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, AssuranceReviewResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreAssuranceReviewRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add assurance review records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), AssuranceReviewPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'assurance_review.create', 'assurance_review', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    private function find(Request $request, string $id): AssuranceReview
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, AssuranceReview $record, int $status = 200): JsonResponse
    {
        return response()->json((new AssuranceReviewResource($record))->resolve($request), $status);
    }
}
