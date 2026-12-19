import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { BedsView } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Beds" }

export default function BedsPage() {
  return (
    <>
      <PageHeader title={"Beds"} description={"Bed inventory and occupancy across this workspace."} />
      <BedsView />
    </>
  )
}
