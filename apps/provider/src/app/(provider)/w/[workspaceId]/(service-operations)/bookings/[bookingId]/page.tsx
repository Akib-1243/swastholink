import { Bookings } from "@/features/workspace"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Booking" }

export default function BookingsDetailPage() {
  return (
    <>
      <PageHeader
        title="Booking"
        description="Confirm a booking, then record whether the visit happened."
      />
      <Bookings />
    </>
  )
}
