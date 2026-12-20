import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { AvailabilityView } from "@/features/service-operations"

export const metadata: Metadata = { title: "Availability" }

export default function AvailabilityPage() {
  return (
    <>
      <PageHeader
        title={"Availability"}
        description={"Service availability windows for booking."}
      />
      <AvailabilityView />
    </>
  )
}
