<?php

declare(strict_types=1);

namespace App\Modules\Governance\Disputes\Controllers;

use App\Modules\Governance\Disputes\Enums\DisputeStatus;
use App\Modules\Governance\Disputes\Models\Dispute;
use App\Modules\Governance\Disputes\Policies\DisputePolicy;
use App\Modules\Governance\Disputes\Queries\DisputeQuery;
use App\Modules\Governance\Disputes\Requests\ResolveDisputeRequest;
use App\Modules\Governance\Disputes\Requests\StoreDisputeRequest;
use App\Modules\Governance\Disputes\Resources\DisputeResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** The disagreements raised about a complaint, an invoice or a payment. */
final class DisputeController
{
    public function __construct(
        private DisputeQuery $disputes,
        private DisputePolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(DisputeStatus::class)],
        ]);

        return Page::response($request, $this->disputes->paginate($this->user($request), $filters, Page::size($request)), DisputeResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    public function store(StoreDisputeRequest $request): JsonResponse
    {
        $user = $this->user($request);
        $workspaceId = $request->validated('workspaceId');
        abort_unless($this->policy->raise($user, $workspaceId), 403, 'You may not raise a dispute here.');

        // A dispute is about exactly one thing.
        $subjects = array_filter([
            $request->validated('complaintId'),
            $request->validated('invoiceId'),
            $request->validated('paymentId'),
        ]);
        abort_if(count($subjects) !== 1, 422, 'A dispute is about one complaint, one invoice or one payment.');

        $dispute = Dispute::query()->create([
            'workspace_id' => $workspaceId,
            'complaint_id' => $request->validated('complaintId'),
            'invoice_id' => $request->validated('invoiceId'),
            'payment_id' => $request->validated('paymentId'),
            'raised_by' => $user->id,
            'details' => $request->validated('details'),
            'status' => DisputeStatus::Open->value,
        ]);
        $this->audit->record($request, 'dispute.create', 'dispute', $dispute->id, workspaceId: $dispute->workspace_id);

        return $this->respond($request, $dispute, 201);
    }

    /** The dispute is taken up for review. */
    public function review(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $dispute = $this->find($request, $id);
        abort_unless($this->policy->manage($this->user($request), $dispute), 403, 'You may not review this dispute.');

        $dispute->step($request->integer('version'), DisputeStatus::InReview);
        $this->audit->record($request, 'dispute.review', 'dispute', $dispute->id, workspaceId: $dispute->workspace_id);

        return $this->respond($request, $dispute);
    }

    /** The claim stands and the dispute is settled. */
    public function resolve(ResolveDisputeRequest $request, string $id): JsonResponse
    {
        $dispute = $this->find($request, $id);
        abort_unless($this->policy->manage($this->user($request), $dispute), 403, 'You may not resolve this dispute.');

        // The person who raised the dispute does not decide it.
        abort_if((int) $dispute->raised_by === (int) $this->user($request)->id, 403, 'The person who raised the dispute may not decide it.');

        $dispute->step($request->integer('version'), DisputeStatus::Resolved, fn (): array => [
            'resolution' => $request->validated('resolution'),
            'decided_by' => $this->user($request)->id,
            'decided_at' => now(),
        ]);
        $this->audit->record($request, 'dispute.resolve', 'dispute', $dispute->id, workspaceId: $dispute->workspace_id);

        return $this->respond($request, $dispute);
    }

    /** The claim does not stand and the dispute is rejected. */
    public function reject(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $dispute = $this->find($request, $id);
        abort_unless($this->policy->manage($this->user($request), $dispute), 403, 'You may not reject this dispute.');

        // The person who raised the dispute does not decide it.
        abort_if((int) $dispute->raised_by === (int) $this->user($request)->id, 403, 'The person who raised the dispute may not decide it.');

        $dispute->step($request->integer('version'), DisputeStatus::Rejected, fn (): array => [
            'decided_by' => $this->user($request)->id,
            'decided_at' => now(),
        ]);
        $this->audit->record($request, 'dispute.reject', 'dispute', $dispute->id, workspaceId: $dispute->workspace_id);

        return $this->respond($request, $dispute);
    }

    private function find(Request $request, string $id): Dispute
    {
        return $this->disputes->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Dispute $dispute, int $status = 200): JsonResponse
    {
        return response()->json((new DisputeResource($dispute))->resolve($request), $status);
    }
}
