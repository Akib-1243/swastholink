<?php

declare(strict_types=1);

namespace App\Modules\Finance\Refunds\Controllers;

use App\Modules\Finance\Refunds\Actions\CreateRefund;
use App\Modules\Finance\Refunds\Enums\RefundStatus;
use App\Modules\Finance\Refunds\Models\Refund;
use App\Modules\Finance\Refunds\Policies\RefundPolicy;
use App\Modules\Finance\Refunds\Queries\RefundQuery;
use App\Modules\Finance\Refunds\Requests\StoreRefundRequest;
use App\Modules\Finance\Refunds\Resources\RefundResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The refund records of a workspace: list, read, create and their steps. */
final class RefundController
{
    public function __construct(
        private RefundQuery $records,
        private RefundPolicy $policy,
        private CreateRefund $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, RefundResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreRefundRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add refund records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), RefundPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'refund.create', 'refund', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** {id}/approve. */
    public function approve(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), RefundStatus::Approved, fn (): array => ['approved_at' => now(), 'approved_by' => $actor->id]);
        $this->audit->record($request, 'refund.approve', 'refund', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Decline: refund. */
    public function decline(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), RefundStatus::Declined);
        $this->audit->record($request, 'refund.decline', 'refund', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): Refund
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Refund $record, int $status = 200): JsonResponse
    {
        return response()->json((new RefundResource($record))->resolve($request), $status);
    }
}
