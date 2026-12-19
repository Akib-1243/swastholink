<?php

declare(strict_types=1);

namespace App\Modules\Analytics\OperationalAnalytics\Queries;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

/**
 * How a workspace runs: appointments by outcome, visits and open tickets.
 * Read from the operational tables when asked; nothing is stored.
 */
final class OperationalAnalyticsQuery
{
    /**
     * @return array<string, mixed>
     */
    public function summary(string $workspaceId, CarbonImmutable $from, CarbonImmutable $to): array
    {
        $appointments = DB::table('appointments')->where('workspace_id', $workspaceId)->whereBetween('starts_at', [$from, $to]);
        $byStatus = (clone $appointments)->groupBy('status')->selectRaw('status, count(*) as total')->pluck('total', 'status');

        return [
            'appointments' => (int) $byStatus->sum(),
            'appointmentsCompleted' => (int) ($byStatus['completed'] ?? 0),
            'appointmentsCancelled' => (int) ($byStatus['cancelled'] ?? 0),
            'appointmentsNoShow' => (int) ($byStatus['no_show'] ?? 0),
            'videoAppointments' => (clone $appointments)->where('visit_mode', 'video')->count(),
            'encountersStarted' => DB::table('encounters')->join('patient_records', 'patient_records.id', '=', 'encounters.record_id')
                ->where('patient_records.workspace_id', $workspaceId)->whereBetween('encounters.started_at', [$from, $to])->count(),
            'openSupportTickets' => DB::table('support_tickets')->where('workspace_id', $workspaceId)->whereIn('status', ['open', 'waiting', 'escalated'])->count(),
        ];
    }
}
