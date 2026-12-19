import { Appointments } from "@/features/workspace"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Completed appointments" }

export default function AppointmentsCompletedPage() {
  return (
    <>
      <PageHeader
        title="Completed appointments"
        description="Visits that took place or that the patient missed."
      />
      <Appointments view="completed" />
    </>
  )
}
