import { Appointments } from "@/features/workspace/appointments"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Appointment details" }

export default function AppointmentPage() {
  return (
    <>
      <PageHeader
        title="Appointment details"
        description="The patient, the visit and its notes."
      />

      <Appointments view="detail" />
    </>
  )
}
