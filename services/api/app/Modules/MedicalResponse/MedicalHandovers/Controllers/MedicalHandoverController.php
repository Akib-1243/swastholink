<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalHandovers\Controllers;

use App\Modules\MedicalResponse\MedicalHandovers\Actions\CreateMedicalHandover;
use App\Modules\MedicalResponse\MedicalHandovers\Enums\MedicalHandoverStatus;
use App\Modules\MedicalResponse\MedicalHandovers\Models\MedicalHandover;
use App\Modules\MedicalResponse\MedicalHandovers\Policies\MedicalHandoverPolicy;
use App\Modules\MedicalResponse\MedicalHandovers\Queries\MedicalHandoverQuery;
use App\Modules\MedicalResponse\MedicalHandovers\Requests\StoreMedicalHandoverRequest;
use App\Modules\MedicalResponse\MedicalHandovers\Resources\MedicalHandoverResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The medical handover records of a workspace: list, read, create and their steps. */
final class MedicalHandoverController
{
    public function __construct(
        private MedicalHandoverQuery $records,
        private MedicalHandoverPolicy $policy,
        private CreateMedicalHandover $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));
        foreach ($page->items() as $record) {
            $this->audit->record($request, 'medical_handover.read', 'medical_handover', $record->id);
        }

        return Page::response($request, $page, MedicalHandoverResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $this->audit->record($request, 'medical_handover.read', 'medical_handover', $record->id);

        return $this->respond($request, $record);
    }

    public function store(StoreMedicalHandoverRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add medical handover records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), MedicalHandoverPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'medical_handover.create', 'medical_handover', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** Accept: medical handover. */
    public function accept(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), MedicalHandoverStatus::Accepted, fn (): array => ['accepted_at' => now()]);
        $this->audit->record($request, 'medical_handover.accept', 'medical_handover', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Refuse: medical handover. */
    public function refuse(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), MedicalHandoverStatus::Refused);
        $this->audit->record($request, 'medical_handover.refuse', 'medical_handover', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): MedicalHandover
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, MedicalHandover $record, int $status = 200): JsonResponse
    {
        return response()->json((new MedicalHandoverResource($record))->resolve($request), $status);
    }
}
