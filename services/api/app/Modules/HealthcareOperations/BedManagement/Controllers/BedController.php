<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BedManagement\Controllers;

use App\Modules\HealthcareOperations\BedManagement\Actions\CreateBed;
use App\Modules\HealthcareOperations\BedManagement\Enums\BedStatus;
use App\Modules\HealthcareOperations\BedManagement\Models\Bed;
use App\Modules\HealthcareOperations\BedManagement\Models\BedAssignment;
use App\Modules\HealthcareOperations\BedManagement\Policies\BedPolicy;
use App\Modules\HealthcareOperations\BedManagement\Queries\BedQuery;
use App\Modules\HealthcareOperations\BedManagement\Requests\AssignBedRequest;
use App\Modules\HealthcareOperations\BedManagement\Requests\StoreBedRequest;
use App\Modules\HealthcareOperations\BedManagement\Requests\UpdateBedRequest;
use App\Modules\HealthcareOperations\BedManagement\Resources\BedResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The beds patients lie in. */
final class BedController
{
    public function __construct(
        private BedQuery $beds,
        private BedPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'wardId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(BedStatus::class)],
        ]);

        return Page::response($request, $this->beds->paginate($this->user($request), $filters, Page::size($request)), BedResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    /** The bed is described or its state changed. */
    public function update(UpdateBedRequest $request, string $id): JsonResponse
    {
        $bed = $this->find($request, $id);
        abort_unless($this->policy->write($this->user($request), $bed), 403, 'You may not change this bed.');

        // A bed that is taken cannot be moved to another ward or renamed.
        abort_if($this->openAssignmentOf($bed) !== null, 409, 'A bed that is taken is not changed until it is released.');

        $bed->changeAtVersion($request->integer('version'), array_filter([
            'code' => $request->validated('code'),
            'status' => $request->validated('status'),
        ], static fn ($value): bool => $value !== null));
        $this->audit->record($request, 'bed.update', 'bed', $bed->id);

        return $this->respond($request, $bed);
    }

    /** A patient takes the bed. */
    public function assign(AssignBedRequest $request, string $id): JsonResponse
    {
        $bed = $this->find($request, $id);
        abort_unless($this->policy->write($this->user($request), $bed), 403, 'You may not assign this bed.');

        // A bed that is already taken is not given to a second patient.
        abort_if($this->openAssignmentOf($bed) !== null, 409, 'This bed is already taken.');
        abort_if($bed->status === BedStatus::Closed, 409, 'A closed bed is not used.');
        abort_if($bed->status === BedStatus::Maintenance, 409, 'A bed in maintenance is not used.');

        // The bed's own state does not change; who is in it is the assignment.
        $bed->changeAtVersion($request->integer('version'), []);

        BedAssignment::query()->create([
            'bed_id' => $bed->id,
            'stay_id' => $request->validated('stayId'),
            'assigned_by' => $this->user($request)->id,
            'starts_at' => now(),
        ]);
        $this->audit->record($request, 'bed.assign', 'bed', $bed->id);

        return $this->respond($request, $bed);
    }

    /** The bed is given up. */
    public function release(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $bed = $this->find($request, $id);
        abort_unless($this->policy->write($this->user($request), $bed), 403, 'You may not release this bed.');

        $assignment = $this->openAssignmentOf($bed);
        abort_if($assignment === null, 409, 'This bed is not taken.');

        $assignment->ends_at = now();
        $assignment->save();

        // The bed is cleaned before the next patient may lie in it.
        $bed->step($request->integer('version'), BedStatus::Cleaning);
        $this->audit->record($request, 'bed.release', 'bed', $bed->id);

        return $this->respond($request, $bed);
    }

    /** Adds a bed to a ward of a facility the actor works in. A new bed is available. */
    public function store(StoreBedRequest $request, CreateBed $create): JsonResponse
    {
        [$record, $workspaceId] = $create->handle($request->validated(), $this->user($request));
        $this->audit->record($request, 'bed.create', 'bed', $record->id, workspaceId: $workspaceId);

        return $this->respond($request, $record, 201);
    }

    private function openAssignmentOf(Bed $bed): ?BedAssignment
    {
        return BedAssignment::query()->where('bed_id', $bed->id)->whereNull('ends_at')->first();
    }

    private function find(Request $request, string $id): Bed
    {
        return $this->beds->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Bed $bed, int $status = 200): JsonResponse
    {
        return response()->json((new BedResource($bed))->resolve($request), $status);
    }
}
