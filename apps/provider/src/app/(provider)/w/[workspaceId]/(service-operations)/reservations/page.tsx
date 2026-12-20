import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ReservationsView } from "@/features/service-operations"

export const metadata: Metadata = { title: "Reservations" }

export default function ReservationsPage() {
  return (
    <>
      <PageHeader
        title={"Reservations"}
        description={"Reservations held against services."}
      />
      <ReservationsView />
    </>
  )
}
