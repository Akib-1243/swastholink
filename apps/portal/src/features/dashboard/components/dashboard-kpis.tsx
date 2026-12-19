import { StatCard } from "@swastholink/ui/components/stat-card"
import { formatDateTime, formatMoney } from "@/components/common/format"
import type { PatientDashboardSummary } from "../types/patient-dashboard"

/** The four numbers a patient checks first. A missing number shows a dash. */
export function DashboardKpis({
  summary,
}: {
  readonly summary: PatientDashboardSummary | null
}) {
  const owed = summary?.outstandingMinor
    .map((row) => formatMoney(row.amountMinor, row.currency))
    .filter(Boolean)
    .join(" + ")

  return (
    <section
      aria-label="Your summary"
      className="grid gap-3 sm:grid-cols-2 lg:grid-cols-4"
    >
      <StatCard
        label="Upcoming appointments"
        value={summary?.upcomingAppointments}
        note={
          summary?.nextAppointmentAt
            ? `Next: ${formatDateTime(summary.nextAppointmentAt)}`
            : summary
              ? "Nothing booked"
              : undefined
        }
        icon="calendar"
      />
      <StatCard
        label="Active prescriptions"
        value={summary?.activePrescriptions}
        note="Not cancelled and still valid"
        icon="pill"
      />
      <StatCard
        label="To pay"
        value={summary ? owed || formatMoney(0) : undefined}
        note={
          summary
            ? `${summary.unpaidInvoices} open invoice${summary.unpaidInvoices === 1 ? "" : "s"}`
            : undefined
        }
        icon="wallet"
      />
      <StatCard
        label="Unread notifications"
        value={summary?.unreadNotifications}
        note={summary ? `${summary.openBookings} open bookings` : undefined}
        icon="bell"
      />
    </section>
  )
}
