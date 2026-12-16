import { Appointments } from "@/features/workspace/appointments"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Upcoming appointments" }

export default function UpcomingAppointmentsPage() {
  return (
    <>
      <PageHeader
        title="Upcoming appointments"
        description="Your scheduled patient visits."
      />
      <Appointments view="upcoming" />
    </>
  )
}
