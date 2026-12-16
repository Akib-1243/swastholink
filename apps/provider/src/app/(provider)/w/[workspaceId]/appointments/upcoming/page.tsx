import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { AppointmentList } from "@/features/appointments"

export const metadata: Metadata = { title: "Upcoming appointments" }

export default function UpcomingAppointmentsPage() {
  return (
    <>
      <PageHeader
        title="Upcoming appointments"
        description="Your scheduled patient visits."
      />
      <AppointmentList />
    </>
  )
}
