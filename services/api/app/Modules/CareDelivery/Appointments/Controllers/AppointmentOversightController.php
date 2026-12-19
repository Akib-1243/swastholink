<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Appointments\Controllers;

use App\Modules\CareDelivery\Appointments\Policies\AppointmentPolicy;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * A read-only view of appointments and bookings across workspaces, for platform staff
 * with `operations.read`. It shows status and timing only: no patient name, reason or
 * note, because staff look for stuck or disputed items, not at anyone's health.
 */
final class AppointmentOversightController
{
    public function __construct(private AppointmentPolicy $policy, private AuditService $audit) {}

    public function appointments(Request $request): JsonResponse
    {
        $filters = $this->authorize($request, 'pending,requested,confirmed,checked_in,completed,cancelled,no_show,declined');
        $at = 'coalesce(appointments.starts_at, schedules.starts_at, appointments.created_at)';

        $page = DB::table('appointments')
            ->join('workspaces', 'workspaces.id', '=', 'appointments.workspace_id')
            ->join('professionals', 'professionals.id', '=', 'appointments.professional_id')
            ->leftJoin('schedules', 'schedules.id', '=', 'appointments.schedule_id')
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('appointments.status', $status))
            ->when($filters['workspaceId'] ?? null, fn ($query, $id) => $query->where('appointments.workspace_id', $id))
            ->selectRaw("appointments.id, appointments.status, appointments.visit_mode, appointments.cancel_reason_code,
                appointments.workspace_id, workspaces.name as workspace_name, professionals.public_name as professional_name,
                appointments.created_at, appointments.updated_at, $at as starts_at")
            ->orderByRaw("$at desc")->orderBy('appointments.id')
            ->paginate(Page::size($request));

        return $this->respond($page, fn (object $row): array => [
            'id' => $row->id,
            'status' => $row->status,
            'startsAt' => $this->time($row->starts_at),
            'visitMode' => $row->visit_mode,
            'cancelReasonCode' => $row->cancel_reason_code,
            'workspaceId' => $row->workspace_id,
            'workspaceName' => $row->workspace_name,
            'professionalName' => $row->professional_name,
            'createdAt' => $this->time($row->created_at),
            'updatedAt' => $this->time($row->updated_at),
        ]);
    }

    public function bookings(Request $request): JsonResponse
    {
        $filters = $this->authorize($request, 'requested,pending,confirmed,completed,cancelled,no_show');

        $page = DB::table('bookings')
            ->join('workspaces', 'workspaces.id', '=', 'bookings.workspace_id')
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('bookings.status', $status))
            ->when($filters['workspaceId'] ?? null, fn ($query, $id) => $query->where('bookings.workspace_id', $id))
            ->select('bookings.id', 'bookings.status', 'bookings.workspace_id', 'workspaces.name as workspace_name',
                'bookings.service_offering_id', 'bookings.appointment_id', 'bookings.created_at', 'bookings.updated_at')
            ->orderByDesc('bookings.created_at')->orderBy('bookings.id')
            ->paginate(Page::size($request));

        return $this->respond($page, fn (object $row): array => [
            'id' => $row->id,
            'status' => $row->status,
            'workspaceId' => $row->workspace_id,
            'workspaceName' => $row->workspace_name,
            'serviceOfferingId' => $row->service_offering_id,
            'appointmentId' => $row->appointment_id,
            'createdAt' => $this->time($row->created_at),
            'updatedAt' => $this->time($row->updated_at),
        ]);
    }

    /** @return array{status?: string, workspaceId?: string} */
    private function authorize(Request $request, string $statuses): array
    {
        abort_unless($this->policy->oversee($request->user()), 403);
        $filters = $request->validate(['status' => ['sometimes', 'in:'.$statuses], 'workspaceId' => ['sometimes', 'uuid']]);
        $this->audit->record($request, 'clinical.care.read', 'care_operation', workspaceId: $filters['workspaceId'] ?? null);

        return $filters;
    }

    /** @param LengthAwarePaginator<int, object> $page */
    private function respond($page, callable $present): JsonResponse
    {
        return response()->json([
            'data' => array_map($present, $page->items()),
            'meta' => ['page' => $page->currentPage(), 'perPage' => $page->perPage(), 'total' => $page->total()],
        ]);
    }

    private function time(?string $value): ?string
    {
        return $value === null ? null : Carbon::parse($value)->utc()->toIso8601ZuluString();
    }
}
