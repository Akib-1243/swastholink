import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { TheatreView } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Theatre" }

export default function TheatrePage() {
  return (
    <>
      <PageHeader
        title={"Theatre"}
        description={"Operating theatre bookings and their status."}
      />
      <TheatreView />
    </>
  )
}
