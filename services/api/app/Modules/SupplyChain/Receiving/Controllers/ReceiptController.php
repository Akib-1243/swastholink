<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Receiving\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Receiving\Actions\CreateReceipt;
use App\Modules\SupplyChain\Receiving\Enums\ReceiptStatus;
use App\Modules\SupplyChain\Receiving\Models\Receipt;
use App\Modules\SupplyChain\Receiving\Policies\ReceiptPolicy;
use App\Modules\SupplyChain\Receiving\Queries\ReceiptQuery;
use App\Modules\SupplyChain\Receiving\Requests\StoreReceiptRequest;
use App\Modules\SupplyChain\Receiving\Resources\ReceiptResource;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The receipt records of a workspace: list, read, create and their steps. */
final class ReceiptController
{
    public function __construct(
        private ReceiptQuery $records,
        private ReceiptPolicy $policy,
        private CreateReceipt $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, ReceiptResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreReceiptRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add receipt records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), ReceiptPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'receipt.create', 'receipt', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** Accept: receipt. */
    public function accept(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ReceiptStatus::Accepted);
        $this->audit->record($request, 'receipt.accept', 'receipt', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Reject: receipt. */
    public function reject(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ReceiptStatus::Rejected);
        $this->audit->record($request, 'receipt.reject', 'receipt', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): Receipt
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Receipt $record, int $status = 200): JsonResponse
    {
        return response()->json((new ReceiptResource($record))->resolve($request), $status);
    }
}
