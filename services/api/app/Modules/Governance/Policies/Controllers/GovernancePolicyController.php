<?php

declare(strict_types=1);

namespace App\Modules\Governance\Policies\Controllers;

use App\Modules\Governance\Policies\Enums\GovernancePolicyStatus;
use App\Modules\Governance\Policies\Models\GovernancePolicy;
use App\Modules\Governance\Policies\Policies\GovernancePolicyPolicy;
use App\Modules\Governance\Policies\Queries\GovernancePolicyQuery;
use App\Modules\Governance\Policies\Requests\StoreGovernancePolicyRequest;
use App\Modules\Governance\Policies\Requests\UpdateGovernancePolicyRequest;
use App\Modules\Governance\Policies\Resources\GovernancePolicyResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** The governance policies of the platform and of the workspaces. */
final class GovernancePolicyController
{
    public function __construct(
        private GovernancePolicyQuery $policies,
        private GovernancePolicyPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(GovernancePolicyStatus::class)],
        ]);

        return Page::response($request, $this->policies->paginate($this->user($request), $filters, Page::size($request)), GovernancePolicyResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    public function store(StoreGovernancePolicyRequest $request): JsonResponse
    {
        $user = $this->user($request);
        $workspaceId = $request->validated('workspaceId');
        abort_unless($this->policy->write($user, $workspaceId), 403, 'You may not write this policy.');

        $policy = GovernancePolicy::query()->create([
            'workspace_id' => $workspaceId,
            'policy_key' => $request->validated('policyKey'),
            'release' => $request->validated('release'),
            'title' => $request->validated('title'),
            'document_id' => $request->validated('documentId'),
            'effective_from' => $request->validated('effectiveFrom'),
            'review_on' => $request->validated('reviewOn'),
            'status' => GovernancePolicyStatus::Draft->value,
        ]);
        $this->audit->record($request, 'governance_policy.create', 'governance_policy', $policy->id, workspaceId: $policy->workspace_id);

        return $this->respond($request, $policy, 201);
    }

    /** A draft is corrected before it is approved. */
    public function update(UpdateGovernancePolicyRequest $request, string $id): JsonResponse
    {
        $policy = $this->find($request, $id);
        abort_unless($this->policy->write($this->user($request), $policy->workspace_id), 403, 'You may not change this policy.');

        abort_unless($policy->status === GovernancePolicyStatus::Draft, 409, 'Only a draft policy may be changed.');

        $changes = [];
        foreach (['title', 'documentId', 'effectiveFrom', 'reviewOn'] as $field) {
            if ($request->has($field)) {
                $changes[$this->column($field)] = $request->validated($field);
            }
        }

        $policy->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'governance_policy.update', 'governance_policy', $policy->id, workspaceId: $policy->workspace_id);

        return $this->respond($request, $policy->refresh());
    }

    /** The policy is approved and comes into force. */
    public function approve(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $policy = $this->find($request, $id);
        abort_unless($this->policy->approve($this->user($request), $policy), 403, 'You may not approve this policy.');

        // An approved policy must say when it comes into force.
        $effectiveFrom = $policy->effective_from;
        abort_if($effectiveFrom === null, 422, 'Say when this policy comes into force before approving it.');

        $policy->step($request->integer('version'), GovernancePolicyStatus::Approved, fn (): array => [
            'approved_by' => $this->user($request)->id,
        ]);
        $this->audit->record($request, 'governance_policy.approve', 'governance_policy', $policy->id, workspaceId: $policy->workspace_id);

        return $this->respond($request, $policy);
    }

    /** The policy is no longer in force, but the record of it is kept. */
    public function retire(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $policy = $this->find($request, $id);
        abort_unless($this->policy->retire($this->user($request), $policy), 403, 'You may not retire this policy.');

        $policy->step($request->integer('version'), GovernancePolicyStatus::Retired);
        $this->audit->record($request, 'governance_policy.retire', 'governance_policy', $policy->id, workspaceId: $policy->workspace_id);

        return $this->respond($request, $policy);
    }

    private function find(Request $request, string $id): GovernancePolicy
    {
        return $this->policies->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, GovernancePolicy $policy, int $status = 200): JsonResponse
    {
        return response()->json((new GovernancePolicyResource($policy))->resolve($request), $status);
    }

    /** The column a request field is stored in. */
    private function column(string $field): string
    {
        return match ($field) {
            'documentId' => 'document_id',
            'effectiveFrom' => 'effective_from',
            'reviewOn' => 'review_on',
            default => $field,
        };
    }
}
