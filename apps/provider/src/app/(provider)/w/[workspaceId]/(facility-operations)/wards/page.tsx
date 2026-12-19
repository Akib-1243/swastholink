import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { WardsView } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Wards" }

export default function WardsPage() {
  return (
    <>
      <PageHeader title={"Wards"} description={"Wards in this workspace."} />
      <WardsView />
    </>
  )
}
