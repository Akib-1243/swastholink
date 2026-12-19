<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OperatingRoomManagement\Controllers;

use App\Modules\HealthcareOperations\OperatingRoomManagement\Actions\CreateOperationBooking;
use App\Modules\HealthcareOperations\OperatingRoomManagement\Enums\OperatingRoomStatus;
use App\Modules\HealthcareOperations\OperatingRoomManagement\Enums\OperationBookingStatus;
use App\Modules\HealthcareOperations\OperatingRoomManagement\Models\OperatingRoom;
use App\Modules\HealthcareOperations\OperatingRoomManagement\Models\OperationBooking;
use App\Modules\HealthcareOperations\OperatingRoomManagement\Policies\OperatingRoomPolicy;
use App\Modules\HealthcareOperations\OperatingRoomManagement\Queries\OperatingRoomQuery;
use App\Modules\HealthcareOperations\OperatingRoomManagement\Requests\StoreOperatingRoomRequest;
use App\Modules\HealthcareOperations\OperatingRoomManagement\Requests\StoreOperationBookingRequest;
use App\Modules\HealthcareOperations\OperatingRoomManagement\Requests\UpdateOperatingRoomRequest;
use App\Modules\HealthcareOperations\OperatingRoomManagement\Resources\OperatingRoomResource;
use App\Modules\HealthcareOperations\OperatingRoomManagement\Resources\OperationBookingResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Shared\Clinical\HospitalWriteGuard;

/** The rooms operations are performed in, and the bookings made for them. */
final class OperatingRoomController
{
    public function __construct(
        private OperatingRoomQuery $rooms,
        private OperatingRoomPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'facilityId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(OperatingRoomStatus::class)],
        ]);

        return Page::response($request, $this->rooms->paginate($this->user($request), $filters, Page::size($request)), OperatingRoomResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respondRoom($request, $this->findRoom($request, $id));
    }

    /** A room is opened for operations. */
    public function store(StoreOperatingRoomRequest $request, HospitalWriteGuard $guard): JsonResponse
    {
        $facilityId = $request->validated('facilityId');
        // Only someone who works where the facility belongs may add a room to it.
        $guard->facility($this->user($request), $facilityId);

        $room = OperatingRoom::query()->create([
            'facility_id' => $facilityId,
            'code' => $request->validated('code'),
            'name' => $request->validated('name'),
            'status' => OperatingRoomStatus::Active->value,
        ]);
        $this->audit->record($request, 'operating_room.create', 'operating_room', $room->id);

        return $this->respondRoom($request, $room, 201);
    }

    /** The room is described or changed. */
    public function update(UpdateOperatingRoomRequest $request, string $roomId): JsonResponse
    {
        $room = $this->findRoom($request, $roomId);
        abort_unless($this->policy->writeRoom($this->user($request), $room), 403, 'You may not change this operating room.');

        $room->changeAtVersion($request->integer('version'), array_filter([
            'code' => $request->validated('code'),
            'name' => $request->validated('name'),
            'status' => $request->validated('status'),
        ], static fn ($value): bool => $value !== null));
        $this->audit->record($request, 'operating_room.update', 'operating_room', $room->id);

        return $this->respondRoom($request, $room);
    }

    /** The room and the team are ready. */
    public function confirm(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $booking = $this->findBooking($request, $id);
        abort_unless($this->policy->workBooking($this->user($request), $booking), 403, 'You may not confirm this operation booking.');

        $booking->step($request->integer('version'), OperationBookingStatus::Confirmed);
        $this->audit->record($request, 'operation_booking.confirm', 'operation_booking', $booking->id);

        return $this->respondBooking($request, $booking);
    }

    /** The operation begins. */
    public function start(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $booking = $this->findBooking($request, $id);
        abort_unless($this->policy->workBooking($this->user($request), $booking), 403, 'You may not start this operation booking.');

        $booking->step($request->integer('version'), OperationBookingStatus::InProgress, fn (): array => [
            'actual_started_at' => now(),
        ]);
        $this->audit->record($request, 'operation_booking.start', 'operation_booking', $booking->id);

        return $this->respondBooking($request, $booking);
    }

    /** The operation is done. */
    public function complete(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $booking = $this->findBooking($request, $id);
        abort_unless($this->policy->workBooking($this->user($request), $booking), 403, 'You may not complete this operation booking.');

        $booking->step($request->integer('version'), OperationBookingStatus::Completed, fn (): array => [
            'actual_ended_at' => now(),
        ]);
        $this->audit->record($request, 'operation_booking.complete', 'operation_booking', $booking->id);

        return $this->respondBooking($request, $booking);
    }

    /** The operation will not happen. */
    public function cancel(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $booking = $this->findBooking($request, $id);
        abort_unless($this->policy->workBooking($this->user($request), $booking), 403, 'You may not cancel this operation booking.');

        $booking->step($request->integer('version'), OperationBookingStatus::Cancelled);
        $this->audit->record($request, 'operation_booking.cancel', 'operation_booking', $booking->id);

        return $this->respondBooking($request, $booking);
    }

    /** Books an operating room for a patient's procedure. Two open bookings of a room never overlap. */
    public function storeOperationBooking(StoreOperationBookingRequest $request, CreateOperationBooking $create): JsonResponse
    {
        [$record, $workspaceId] = $create->handle($request->validated(), $this->user($request));
        $this->audit->record($request, 'operation_booking.create', 'operation_booking', $record->id, workspaceId: $workspaceId);

        return $this->respondBooking($request, $record, 201);
    }

    private function findRoom(Request $request, string $id): OperatingRoom
    {
        return $this->rooms->visibleTo($this->user($request))->findOrFail($id);
    }

    private function findBooking(Request $request, string $id): OperationBooking
    {
        return $this->rooms->visibleBookingsTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respondRoom(Request $request, OperatingRoom $room, int $status = 200): JsonResponse
    {
        return response()->json((new OperatingRoomResource($room))->resolve($request), $status);
    }

    private function respondBooking(Request $request, OperationBooking $booking, int $status = 200): JsonResponse
    {
        return response()->json((new OperationBookingResource($booking))->resolve($request), $status);
    }
}
