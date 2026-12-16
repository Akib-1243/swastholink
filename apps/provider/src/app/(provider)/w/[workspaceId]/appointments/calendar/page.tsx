import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { AppointmentCalendar } from "@/features/appointments"

export const metadata: Metadata = { title: "Appointment calendar" }

export default function AppointmentCalendarPage() {
  return (
    <>
      <PageHeader
        title="Appointment calendar"
        description="Your appointments by date."
      />
      <AppointmentCalendar />
    </>
  )
}
