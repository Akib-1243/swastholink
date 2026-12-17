<?php

declare(strict_types=1);

namespace App\Modules\Governance\RiskManagement\Controllers;

use App\Modules\Governance\RiskManagement\Enums\RiskRegisterStatus;
use App\Modules\Governance\RiskManagement\Models\RiskRegister;
use App\Modules\Governance\RiskManagement\Policies\RiskRegisterPolicy;
use App\Modules\Governance\RiskManagement\Queries\RiskRegisterQuery;
use App\Modules\Governance\RiskManagement\Requests\StoreRiskRegisterRequest;
use App\Modules\Governance\RiskManagement\Resources\RiskRegisterResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The risks a workspace has registered. */
final class RiskRegisterController
{
    public function __construct(
        private RiskRegisterQuery $risks,
        private RiskRegisterPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(RiskRegisterStatus::class)],
        ]);

        return Page::response($request, $this->risks->paginate($this->user($request), $filters, Page::size($request)), RiskRegisterResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    public function store(StoreRiskRegisterRequest $request): JsonResponse
    {
        $workspaceId = $request->validated('workspaceId');
        abort_unless($this->policy->register($this->user($request), $workspaceId), 403, 'You may not register this risk.');

        $risk = RiskRegister::query()->create([
            'workspace_id' => $workspaceId,
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
            'likelihood' => $request->validated('likelihood'),
            'impact' => $request->validated('impact'),
            'owner_id' => $request->validated('ownerId'),
            'treatment' => $request->validated('treatment'),
            'review_on' => $request->validated('reviewOn'),
            'status' => RiskRegisterStatus::Open->value,
        ]);
        $this->audit->record($request, 'risk_register.create', 'risk_register', $risk->id, workspaceId: $risk->workspace_id);

        return $this->respond($request, $risk, 201);
    }

    /** The workspace agrees the risk is a real one. */
    public function accept(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $risk = $this->find($request, $id);
        abort_unless($this->policy->manage($this->user($request), $risk), 403, 'You may not accept this risk.');

        $risk->step($request->integer('version'), RiskRegisterStatus::Accepted);
        $this->audit->record($request, 'risk_register.accept', 'risk_register', $risk->id, workspaceId: $risk->workspace_id);

        return $this->respond($request, $risk);
    }

    /** The treatment has brought the risk down. */
    public function reduce(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $risk = $this->find($request, $id);
        abort_unless($this->policy->manage($this->user($request), $risk), 403, 'You may not reduce this risk.');

        $risk->step($request->integer('version'), RiskRegisterStatus::Reduced);
        $this->audit->record($request, 'risk_register.reduce', 'risk_register', $risk->id, workspaceId: $risk->workspace_id);

        return $this->respond($request, $risk);
    }

    /** The risk no longer stands. */
    public function close(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $risk = $this->find($request, $id);
        abort_unless($this->policy->manage($this->user($request), $risk), 403, 'You may not close this risk.');

        $risk->step($request->integer('version'), RiskRegisterStatus::Closed);
        $this->audit->record($request, 'risk_register.close', 'risk_register', $risk->id, workspaceId: $risk->workspace_id);

        return $this->respond($request, $risk);
    }

    private function find(Request $request, string $id): RiskRegister
    {
        return $this->risks->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, RiskRegister $risk, int $status = 200): JsonResponse
    {
        return response()->json((new RiskRegisterResource($risk))->resolve($request), $status);
    }
}
