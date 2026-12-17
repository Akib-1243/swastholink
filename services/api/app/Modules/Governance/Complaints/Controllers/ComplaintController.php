<?php

declare(strict_types=1);

namespace App\Modules\Governance\Complaints\Controllers;

use App\Modules\Governance\Complaints\Enums\ComplaintStatus;
use App\Modules\Governance\Complaints\Models\Complaint;
use App\Modules\Governance\Complaints\Policies\ComplaintPolicy;
use App\Modules\Governance\Complaints\Queries\ComplaintQuery;
use App\Modules\Governance\Complaints\Requests\StoreComplaintRequest;
use App\Modules\Governance\Complaints\Resources\ComplaintResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The complaints made against a workspace, and what was done about them. */
final class ComplaintController
{
    public function __construct(
        private ComplaintQuery $complaints,
        private ComplaintPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(ComplaintStatus::class)],
        ]);

        return Page::response($request, $this->complaints->paginate($this->user($request), $filters, Page::size($request)), ComplaintResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    public function store(StoreComplaintRequest $request): JsonResponse
    {
        $user = $this->user($request);
        $workspaceId = $request->validated('workspaceId');
        abort_unless($this->policy->submit($user, $workspaceId), 403, 'You may not make a complaint here.');

        $complaint = Complaint::query()->create([
            'workspace_id' => $workspaceId,
            'submitted_by' => $user->id,
            'patient_id' => $request->validated('patientId'),
            'complaint_number' => $request->validated('complaintNumber'),
            'category' => $request->validated('category'),
            'body_encrypted' => $request->validated('body'),
            'status' => ComplaintStatus::Received->value,
        ]);
        $this->audit->record($request, 'complaint.create', 'complaint', $complaint->id, workspaceId: $complaint->workspace_id);

        return $this->respond($request, $complaint, 201);
    }

    /** The complaint is taken up for review. */
    public function review(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $complaint = $this->find($request, $id);
        abort_unless($this->policy->manage($this->user($request), $complaint), 403, 'You may not review this complaint.');

        $complaint->step($request->integer('version'), ComplaintStatus::InReview);
        $this->audit->record($request, 'complaint.review', 'complaint', $complaint->id, workspaceId: $complaint->workspace_id);

        return $this->respond($request, $complaint);
    }

    /** The person who made the complaint is told what was done. */
    public function answer(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $complaint = $this->find($request, $id);
        abort_unless($this->policy->manage($this->user($request), $complaint), 403, 'You may not answer this complaint.');

        $complaint->step($request->integer('version'), ComplaintStatus::Answered, fn (): array => [
            'answered_at' => now(),
        ]);
        $this->audit->record($request, 'complaint.answer', 'complaint', $complaint->id, workspaceId: $complaint->workspace_id);

        return $this->respond($request, $complaint);
    }

    /** The matter is settled and the complaint is closed. */
    public function close(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $complaint = $this->find($request, $id);
        abort_unless($this->policy->manage($this->user($request), $complaint), 403, 'You may not close this complaint.');

        $complaint->step($request->integer('version'), ComplaintStatus::Closed);
        $this->audit->record($request, 'complaint.close', 'complaint', $complaint->id, workspaceId: $complaint->workspace_id);

        return $this->respond($request, $complaint);
    }

    private function find(Request $request, string $id): Complaint
    {
        return $this->complaints->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Complaint $complaint, int $status = 200): JsonResponse
    {
        return response()->json((new ComplaintResource($complaint))->resolve($request), $status);
    }
}
