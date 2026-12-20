<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Appointments\Services;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\HealthcareNetwork\Patients\Queries\PatientQuery;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use App\Shared\Http\Page;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Per-request provider scope. Never take the acting professional from a form. */
final class ProviderCare
{
    /**
     * The time an appointment really starts: its own slot time, or the schedule's
     * for rows booked before slots existed. Used wherever a query filters or sorts,
     * because those rows have no `appointments.starts_at`.
     */
    public const EFFECTIVE_STARTS_AT = 'coalesce(appointments.starts_at, schedules.starts_at)';

    public readonly string $workspace;

    public readonly ?string $professional;

    public function __construct(
        private Request $request,
        ProviderAccess $providers,
        public PatientQuery $patients,
        public ConsentEvaluationService $consents,
        private AuditService $audit,
    ) {
        $this->workspace = $request->validate(['workspaceId' => 'required|uuid'])['workspaceId'];
        abort_unless(in_array($this->workspace, $providers->workspaceIds($request->user()), true), 403);
        $this->professional = $providers->professional($request->user())?->id;
    }

    public function owned(string $table): Builder
    {
        abort_if($this->professional === null, 403);

        return DB::table($table)->where("$table.workspace_id", $this->workspace)
            ->where("$table.professional_id", $this->professional);
    }

    public function appointments(): Builder
    {
        // Qualified throughout: `appointments` now carries its own starts_at, so an
        // unqualified reference would be ambiguous against the joined `schedules`.
        return $this->owned('appointments')->join('schedules', 'schedules.id', '=', 'appointments.schedule_id')
            ->select('appointments.*', 'schedules.starts_at as schedule_starts_at')
            ->whereIn('appointments.patient_id', $this->patients->visibleTo($this->request->user(), $this->workspace)->select('patients.id'));
    }

    public function orderPatients(string $action): Builder
    {
        return $this->consents->activeFor($this->request->user())->where('recipient_workspace_id', $this->workspace)
            ->whereHas('scopes', fn ($q) => $q->where('action', $action)->where('record_kind', ClinicalRecordKind::DiagnosticReport))
            ->select('patient_id')->toBase();
    }

    /** @param array<string,mixed> $fields */
    public function create(string $table, array $fields): string
    {
        abort_if($this->professional === null, 403);
        $id = (string) Str::uuid();
        DB::table($table)->insert([...$fields, 'id' => $id, 'workspace_id' => $this->workspace,
            'professional_id' => $this->professional, 'created_at' => now(), 'updated_at' => now()]);
        $this->log($id, true);

        return $id;
    }

    /** @param array<string,mixed> $fields */
    public function change(string $table, string $id, array $fields): void
    {
        $version = $this->request->validate(['version' => 'required|integer|min:1'])['version'];
        abort_unless($this->owned($table)->where('id', $id)->where('version', $version)
            ->update([...$fields, 'updated_at' => now(), 'version' => $version + 1]) === 1, 409);
        $this->log($id, true);
    }

    public function log(string $id, bool $write = false): void
    {
        $request = $this->request;
        if ($write) {
            $this->audit->record($request, 'clinical.care.write', 'care_operation', $id, workspaceId: $this->workspace);
        } else {
            $this->audit->record($request, 'clinical.care.read', 'care_operation', $id, workspaceId: $this->workspace);
        }
    }

    public function respond(Builder $query, ?string $id = null, int $status = 200): JsonResponse
    {
        if ($id !== null) {
            $row = $query->where($query->from.'.id', $id)->firstOrFail();

            return response()->json($this->present($row), $status);
        }
        $page = $query->orderBy($query->from.'.id')->paginate(Page::size($this->request));

        return response()->json(['data' => array_map($this->present(...), $page->items()),
            'meta' => ['page' => $page->currentPage(), 'perPage' => $page->perPage(), 'total' => $page->total()]]);
    }

    /** @return array<string,mixed> */
    private function present(object $row): array
    {
        $this->log($row->id);

        // An appointment booked against a slot carries its own time. One booked
        // through the older schedule path still takes the time from the schedule.
        $startsAt = $row->starts_at ?? $row->schedule_starts_at ?? null;

        return array_filter([
            'id' => $row->id, 'version' => $row->version, 'patientId' => $row->patient_id ?? null,
            'status' => $row->status ?? null,
            'startsAt' => $startsAt !== null ? Carbon::parse($startsAt)->utc()->toIso8601ZuluString() : null,
            'available' => isset($row->available) ? (bool) $row->available : null,
            'booked' => isset($row->booked) ? (bool) $row->booked : null,
            // Slot-booked appointments: what the provider needs to move them to another slot.
            'slotId' => $row->slot_id ?? null,
            'professionalId' => $row->professional_id ?? null,
            'visitMode' => $row->visit_mode ?? null,
            'visitType' => $row->visit_type ?? null,
            'serialNumber' => $row->serial_number ?? null,
            'reason' => $row->reason ?? null,
        ], fn ($v) => $v !== null);
    }
}
