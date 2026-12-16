import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { AvailabilityForm } from "@/features/appointments"

export const metadata: Metadata = { title: "Availability" }

export default function AvailabilityPage() {
  return (
    <>
      <PageHeader
        title="Availability"
        description="The weekly hours when patients can book you."
      />
      <AvailabilityForm />
    </>
  )
}
