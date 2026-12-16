import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { AppointmentRequestList } from "@/features/appointments"

export const metadata: Metadata = { title: "Appointment requests" }

export default function AppointmentRequestsPage() {
  return (
    <>
      <PageHeader
        title="Appointment requests"
        description="Requests that need your answer."
      />
      <AppointmentRequestList />
    </>
  )
}
