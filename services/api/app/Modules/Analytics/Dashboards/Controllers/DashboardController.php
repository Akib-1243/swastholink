<?php

declare(strict_types=1);

namespace App\Modules\Analytics\Dashboards\Controllers;

use App\Modules\Analytics\Dashboards\Policies\DashboardPolicy;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * SL-API-666 and SL-API-668. Each answer is a handful of counts read when
 * asked; nothing is stored, and no other person's data is named.
 */
final class DashboardController
{
    public function __construct(private DashboardPolicy $policy) {}

    /** The patient's own: what is coming up and what is owed. */
    public function patient(Request $request): JsonResponse
    {
        $actor = $this->user($request);
        $patientId = $this->policy->ownPatientId($actor);
        $upcoming = DB::table('appointments')->where('patient_id', $patientId)->whereIn('status', ['requested', 'confirmed', 'checked_in'])->where('starts_at', '>=', now());
        $unpaid = DB::table('invoices')->join('billing_accounts', 'billing_accounts.id', '=', 'invoices.billing_account_id')
            ->where('billing_accounts.patient_id', $patientId)->whereIn('invoices.status', ['issued', 'part_paid']);

        return response()->json([
            'upcomingAppointments' => (clone $upcoming)->count(),
            'nextAppointmentAt' => ($next = (clone $upcoming)->min('starts_at')) === null ? null : now()->parse($next)->toIso8601ZuluString(),
            'openBookings' => DB::table('bookings')->where('patient_id', $patientId)->whereIn('status', ['requested', 'pending', 'confirmed'])->count(),
            'activePrescriptions' => DB::table('prescriptions')->join('patient_records', 'patient_records.id', '=', 'prescriptions.record_id')
                ->where('patient_records.patient_id', $patientId)->where('prescriptions.status', 'issued')
                ->where(fn ($query) => $query->whereNull('prescriptions.valid_until')->orWhere('prescriptions.valid_until', '>=', now()))->count(),
            'unpaidInvoices' => (clone $unpaid)->count(),
            'outstandingMinor' => (clone $unpaid)->groupBy('invoices.currency')
                ->selectRaw('invoices.currency as currency, sum(invoices.total_minor - invoices.amount_paid_minor) as amount')->get()
                ->map(fn (object $row): array => ['currency' => $row->currency, 'amountMinor' => (int) $row->amount])->all(),
            'unreadNotifications' => DB::table('notifications')->where('user_id', $actor->id)->whereNull('read_at')->count(),
        ]);
    }

    /** The platform at a glance, for staff who may enter the admin app. */
    public function admin(Request $request): JsonResponse
    {
        $this->policy->assertAdmin($this->user($request));
        $day = now('Asia/Dhaka')->startOfDay()->utc();

        return response()->json([
            'activeAccounts' => DB::table('users')->where('status', 'active')->count(),
            'activeWorkspaces' => DB::table('workspaces')->where('status', 'active')->count(),
            'pendingVerifications' => DB::table('verification_requests')->where('status', 'submitted')->count(),
            'openSupportTickets' => DB::table('support_tickets')->whereIn('status', ['open', 'waiting', 'escalated'])->count(),
            'appointmentsToday' => DB::table('appointments')->where('starts_at', '>=', $day)->where('starts_at', '<', $day->copy()->addDay())->where('status', '!=', 'cancelled')->count(),
        ]);
    }

    private function user(Request $request): User
    {
        /** @var User */
        return $request->user();
    }
}
