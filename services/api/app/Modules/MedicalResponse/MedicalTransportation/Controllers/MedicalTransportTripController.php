<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalTransportation\Controllers;

use App\Modules\MedicalResponse\MedicalTransportation\Actions\CreateMedicalTransportTrip;
use App\Modules\MedicalResponse\MedicalTransportation\Enums\MedicalTransportTripStatus;
use App\Modules\MedicalResponse\MedicalTransportation\Models\MedicalTransportTrip;
use App\Modules\MedicalResponse\MedicalTransportation\Policies\MedicalTransportTripPolicy;
use App\Modules\MedicalResponse\MedicalTransportation\Queries\MedicalTransportTripQuery;
use App\Modules\MedicalResponse\MedicalTransportation\Requests\StoreMedicalTransportTripRequest;
use App\Modules\MedicalResponse\MedicalTransportation\Resources\MedicalTransportTripResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The medical transport trip records of a workspace: list, read, create and their steps. */
final class MedicalTransportTripController
{
    public function __construct(
        private MedicalTransportTripQuery $records,
        private MedicalTransportTripPolicy $policy,
        private CreateMedicalTransportTrip $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, MedicalTransportTripResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreMedicalTransportTripRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add medical transport trip records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), MedicalTransportTripPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'medical_transport_trip.create', 'medical_transport_trip', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** Start: medical transport trip. */
    public function start(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), MedicalTransportTripStatus::Moving);
        $this->audit->record($request, 'medical_transport_trip.start', 'medical_transport_trip', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Arrive: medical transport trip. */
    public function arrive(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), MedicalTransportTripStatus::Arrived);
        $this->audit->record($request, 'medical_transport_trip.arrive', 'medical_transport_trip', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Cancel: medical transport trip. */
    public function cancel(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), MedicalTransportTripStatus::Cancelled);
        $this->audit->record($request, 'medical_transport_trip.cancel', 'medical_transport_trip', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): MedicalTransportTrip
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, MedicalTransportTrip $record, int $status = 200): JsonResponse
    {
        return response()->json((new MedicalTransportTripResource($record))->resolve($request), $status);
    }
}
