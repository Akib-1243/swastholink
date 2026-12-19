import { getDashboard } from "../api/get-dashboard"
import { DashboardKpis } from "./dashboard-kpis"
import { QuickActions } from "./quick-actions"
import { UpcomingAppointments } from "./upcoming-appointments"
import { VisitsChart } from "./visits-chart"

/** The patient's home: numbers first, then shortcuts, then what is next. */
export async function PatientDashboard() {
  const { summary, upcoming, past } = await getDashboard()

  return (
    <div className="space-y-6">
      <DashboardKpis summary={summary.status === "ok" ? summary.value : null} />
      <div className="grid gap-4 lg:grid-cols-5">
        <div className="lg:col-span-3">
          <UpcomingAppointments
            appointments={upcoming.status === "ok" ? upcoming.value.data : null}
          />
        </div>
        <div className="lg:col-span-2">
          <VisitsChart
            appointments={past.status === "ok" ? past.value.data : null}
          />
        </div>
      </div>
      <QuickActions />
    </div>
  )
}
