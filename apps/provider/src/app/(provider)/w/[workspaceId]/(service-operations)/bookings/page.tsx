import { Bookings } from "@/features/workspace"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Bookings" }

export default function BookingsPage() {
  return (
    <>
      <PageHeader
        title="Bookings"
        description="Service, test and package bookings patients made with this workspace."
      />
      <Bookings />
    </>
  )
}
