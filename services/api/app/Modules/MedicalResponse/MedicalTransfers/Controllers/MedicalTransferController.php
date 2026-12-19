<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalTransfers\Controllers;

use App\Modules\MedicalResponse\MedicalTransfers\Actions\CreateMedicalTransfer;
use App\Modules\MedicalResponse\MedicalTransfers\Enums\MedicalTransferStatus;
use App\Modules\MedicalResponse\MedicalTransfers\Models\MedicalTransfer;
use App\Modules\MedicalResponse\MedicalTransfers\Policies\MedicalTransferPolicy;
use App\Modules\MedicalResponse\MedicalTransfers\Queries\MedicalTransferQuery;
use App\Modules\MedicalResponse\MedicalTransfers\Requests\StoreMedicalTransferRequest;
use App\Modules\MedicalResponse\MedicalTransfers\Resources\MedicalTransferResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The medical transfer records of a workspace: list, read, create and their steps. */
final class MedicalTransferController
{
    public function __construct(
        private MedicalTransferQuery $records,
        private MedicalTransferPolicy $policy,
        private CreateMedicalTransfer $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));
        foreach ($page->items() as $record) {
            $this->audit->record($request, 'medical_transfer.read', 'medical_transfer', $record->id);
        }

        return Page::response($request, $page, MedicalTransferResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $this->audit->record($request, 'medical_transfer.read', 'medical_transfer', $record->id);

        return $this->respond($request, $record);
    }

    public function store(StoreMedicalTransferRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add medical transfer records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), MedicalTransferPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'medical_transfer.create', 'medical_transfer', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** Accept: medical transfer. */
    public function accept(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), MedicalTransferStatus::Accepted, fn (): array => ['accepted_at' => now(), 'accepted_by' => $actor->id]);
        $this->audit->record($request, 'medical_transfer.accept', 'medical_transfer', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Decline: medical transfer. */
    public function decline(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), MedicalTransferStatus::Declined);
        $this->audit->record($request, 'medical_transfer.decline', 'medical_transfer', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Start: medical transfer. */
    public function start(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), MedicalTransferStatus::InTransit);
        $this->audit->record($request, 'medical_transfer.start', 'medical_transfer', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Complete: medical transfer. */
    public function complete(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), MedicalTransferStatus::Completed);
        $this->audit->record($request, 'medical_transfer.complete', 'medical_transfer', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Cancel: medical transfer. */
    public function cancel(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), MedicalTransferStatus::Cancelled);
        $this->audit->record($request, 'medical_transfer.cancel', 'medical_transfer', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): MedicalTransfer
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, MedicalTransfer $record, int $status = 200): JsonResponse
    {
        return response()->json((new MedicalTransferResource($record))->resolve($request), $status);
    }
}
