<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reservations\Controllers;

use App\Modules\HealthcareAccess\Reservations\Actions\ChangeReservationStatus;
use App\Modules\HealthcareAccess\Reservations\Actions\CreateReservation;
use App\Modules\HealthcareAccess\Reservations\Enums\ReservationStatus;
use App\Modules\HealthcareAccess\Reservations\Queries\ReservationQuery;
use App\Modules\HealthcareAccess\Reservations\Requests\ChangeReservationStatusRequest;
use App\Modules\HealthcareAccess\Reservations\Requests\StoreReservationRequest;
use App\Modules\HealthcareAccess\Reservations\Resources\ReservationResource;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Audit\Enums\AuditAction;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * The places a patient holds for a short time.
 *
 * A hold is taken, used, or given up. Only the use and the release are served
 * here; taking a hold needs the availability it names, which the Availability
 * module owns.
 */
final class ReservationController
{
    public function __construct(
        private ReservationQuery $reservations,
        private ProviderAccess $providers,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate(['status' => ['sometimes', 'nullable', 'in:held,used,released,expired']]);
        $page = $this->reservations->paginate(
            $request->user(),
            Page::size($request),
            $filters['status'] ?? null,
            $this->providers->workspaceIds($request->user()),
        );

        return Page::response($request, $page, ReservationResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $reservation = $this->reservations->find($request->user(), $id, $this->providers->workspaceIds($request->user()));

        return response()->json((new ReservationResource($reservation))->resolve($request));
    }

    /** A booking took the held place. */
    public function use(ChangeReservationStatusRequest $request, string $id, ChangeReservationStatus $change): JsonResponse
    {
        return $this->transition($request, $id, $change, ReservationStatus::Used);
    }

    /** The hold was given up before it was used. */
    public function release(ChangeReservationStatusRequest $request, string $id, ChangeReservationStatus $change): JsonResponse
    {
        return $this->transition($request, $id, $change, ReservationStatus::Released);
    }

    /** Holds places for a few minutes while the booking is made. */
    public function store(StoreReservationRequest $request, CreateReservation $create): JsonResponse
    {
        $reservation = $create->handle($request->user(), $request->validated('availabilityId'), (int) ($request->validated('quantity') ?? 1));
        $this->audit->record($request, 'reservation.create', 'reservation', $reservation->id);

        return response()->json((new ReservationResource($reservation))->resolve($request), 201);
    }

    private function transition(ChangeReservationStatusRequest $request, string $id, ChangeReservationStatus $change, ReservationStatus $status): JsonResponse
    {
        $reservation = $change->handle(
            $request,
            $this->reservations->find($request->user(), $id, $this->providers->workspaceIds($request->user())),
            $status,
        );

        $this->audit->record($request,
            match ($status) {
                ReservationStatus::Used => AuditAction::ReservationUsed->value,
                ReservationStatus::Released => AuditAction::ReservationReleased->value,
                default => throw new \LogicException('Unexpected reservation status: '.$status->value),
            },
            'reservation', $reservation->id,
            workspaceId: $reservation->availability?->serviceOffering?->workspace_id);

        return response()->json((new ReservationResource($reservation->refresh()))->resolve($request));
    }
}
