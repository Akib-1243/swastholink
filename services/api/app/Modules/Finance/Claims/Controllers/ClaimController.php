<?php

declare(strict_types=1);

namespace App\Modules\Finance\Claims\Controllers;

use App\Modules\Finance\Claims\Actions\CreateClaim;
use App\Modules\Finance\Claims\Enums\ClaimStatus;
use App\Modules\Finance\Claims\Models\Claim;
use App\Modules\Finance\Claims\Policies\ClaimPolicy;
use App\Modules\Finance\Claims\Queries\ClaimQuery;
use App\Modules\Finance\Claims\Requests\StoreClaimRequest;
use App\Modules\Finance\Claims\Resources\ClaimResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The claim records of a workspace: list, read, create and their steps. */
final class ClaimController
{
    public function __construct(
        private ClaimQuery $records,
        private ClaimPolicy $policy,
        private CreateClaim $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, ClaimResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreClaimRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add claim records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), ClaimPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'claim.create', 'claim', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** {id}/submit. */
    public function submit(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ClaimStatus::Submitted, fn (): array => ['submitted_at' => now()]);
        $this->audit->record($request, 'claim.submit', 'claim', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** The insurer has started to review a submitted claim. */
    public function review(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ClaimStatus::InReview);
        $this->audit->record($request, 'claim.review', 'claim', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): Claim
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Claim $record, int $status = 200): JsonResponse
    {
        return response()->json((new ClaimResource($record))->resolve($request), $status);
    }
}
