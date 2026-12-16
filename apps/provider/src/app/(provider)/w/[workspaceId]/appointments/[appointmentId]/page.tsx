import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { AppointmentActions, AppointmentDetails } from "@/features/appointments"

export const metadata: Metadata = { title: "Appointment details" }

export default async function AppointmentPage({
  params,
}: {
  readonly params: Promise<{ appointmentId: string }>
}) {
  const { appointmentId } = await params

  return (
    <>
      <PageHeader
        title="Appointment details"
        description="The patient, the visit and its notes."
      />
      <div className="grid items-start gap-6 lg:grid-cols-[1fr_20rem]">
        <AppointmentDetails appointmentId={appointmentId} />
        <AppointmentActions />
      </div>
    </>
  )
}
