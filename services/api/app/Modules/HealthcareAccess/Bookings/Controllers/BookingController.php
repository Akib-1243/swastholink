<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Bookings\Controllers;

use App\Modules\HealthcareAccess\Bookings\Actions\ChangeBookingStatus;
use App\Modules\HealthcareAccess\Bookings\Enums\BookingStatus;
use App\Modules\HealthcareAccess\Bookings\Models\Booking;
use App\Modules\HealthcareAccess\Bookings\Policies\BookingPolicy;
use App\Modules\HealthcareAccess\Bookings\Requests\ChangeBookingStatusRequest;
use App\Modules\HealthcareAccess\Bookings\Requests\StoreBookingRequest;
use App\Modules\HealthcareAccess\Bookings\Resources\BookingResource;
use App\Modules\HealthcareAccess\Bookings\Services\BookingService;
use App\Modules\Platform\Audit\Enums\AuditAction;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Bookings. Without `workspaceId` these are the signed-in patient's own; with it,
 * the bookings that workspace serves, for someone who works there.
 */
final class BookingController
{
    public function __construct(private BookingService $bookings, private AuditService $audit, private BookingPolicy $policy) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'status' => ['sometimes', 'nullable', 'in:requested,pending,confirmed,completed,cancelled,no_show'],
            'workspaceId' => ['sometimes', 'uuid'],
        ]);
        $workspaceId = $this->servedWorkspace($request, $filters['workspaceId'] ?? null);
        $page = $workspaceId !== null
            ? $this->bookings->paginateForWorkspace($workspaceId, Page::size($request), $filters['status'] ?? null)
            : $this->bookings->paginate($request->user(), Page::size($request), $filters['status'] ?? null);

        return Page::response($request, $page, BookingResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $workspaceId = $this->servedWorkspace($request, $request->validate(['workspaceId' => ['sometimes', 'uuid']])['workspaceId'] ?? null);
        $booking = $workspaceId !== null
            ? $this->bookings->findForWorkspace($workspaceId, $id)
            : $this->bookings->find($request->user(), $id);

        return response()->json((new BookingResource($booking))->resolve($request));
    }

    /** The workspace asked for, once Laravel has checked the actor works there. */
    private function servedWorkspace(Request $request, ?string $workspaceId): ?string
    {
        if ($workspaceId === null) {
            return null;
        }
        abort_unless($this->policy->servesWorkspace($request->user(), $workspaceId), 403);
        // A provider reading patients' bookings is recorded, as provider reads of appointments are.
        $this->audit->record($request, 'clinical.care.read', 'care_operation', $request->route('id'), workspaceId: $workspaceId);

        return $workspaceId;
    }

    public function store(StoreBookingRequest $request): JsonResponse
    {
        // The patient may only book for their own profile.
        $patient = $this->bookings->ownPatient($request->user());
        abort_unless($request->validated('patientId') === $patient->id, 403, 'You may only book for yourself.');

        $offering = $this->bookings->offeredServiceOffering($request->validated('serviceOfferingId'));
        $appointmentId = $request->validated('appointmentId');

        // A booking names the provider it is for: either the offering, or the appointment it is about.
        abort_if($offering === null && $appointmentId === null, 422, 'Name the service or the appointment you are booking.');

        $workspaceId = $offering?->workspace_id ?? $this->bookings->appointmentWorkspace($appointmentId, $patient->id);

        $booking = Booking::query()->create([
            'patient_id' => $patient->id,
            'workspace_id' => $workspaceId,
            'service_offering_id' => $offering?->id,
            'appointment_id' => $appointmentId,
            'status' => BookingStatus::Requested->value,
            'patient_note' => $request->validated('patientNote'),
        ]);
        $this->audit->record($request, 'clinical.care.write', 'care_operation', $booking->id, workspaceId: $booking->workspace_id);

        return response()->json((new BookingResource($booking->refresh()))->resolve($request), 201);
    }

    /** The provider accepts the booking. */
    public function confirm(ChangeBookingStatusRequest $request, string $id, ChangeBookingStatus $change): JsonResponse
    {
        return $this->transition($request, $id, $change, BookingStatus::Confirmed);
    }

    /** The visit happened. */
    public function complete(ChangeBookingStatusRequest $request, string $id, ChangeBookingStatus $change): JsonResponse
    {
        return $this->transition($request, $id, $change, BookingStatus::Completed);
    }

    /** The booking will not go ahead. */
    public function cancel(ChangeBookingStatusRequest $request, string $id, ChangeBookingStatus $change): JsonResponse
    {
        return $this->transition($request, $id, $change, BookingStatus::Cancelled);
    }

    /** The patient did not come. */
    public function noShow(ChangeBookingStatusRequest $request, string $id, ChangeBookingStatus $change): JsonResponse
    {
        return $this->transition($request, $id, $change, BookingStatus::NoShow);
    }

    private function transition(ChangeBookingStatusRequest $request, string $id, ChangeBookingStatus $change, BookingStatus $status): JsonResponse
    {
        $booking = $change->handle($request, $this->bookings->findForChange($request->user(), $id), $status);

        $this->audit->record($request,
            match ($status) {
                BookingStatus::Requested => AuditAction::BookingRequested->value,
                BookingStatus::Confirmed => AuditAction::BookingConfirmed->value,
                BookingStatus::Completed => AuditAction::BookingCompleted->value,
                BookingStatus::Cancelled => AuditAction::BookingCancelled->value,
                BookingStatus::NoShow => AuditAction::BookingNoShow->value,
                default => throw new \LogicException('Unexpected booking status: '.$status->value),
            },
            'booking', $booking->id,
            workspaceId: $booking->workspace_id);

        return response()->json((new BookingResource($booking->refresh()))->resolve($request));
    }
}
