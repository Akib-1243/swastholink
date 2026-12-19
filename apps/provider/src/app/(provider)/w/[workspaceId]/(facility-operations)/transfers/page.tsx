import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { TransfersView } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Transfers" }

export default function TransfersPage() {
  return (
    <>
      <PageHeader title={"Transfers"} description={"Patient transfers between locations."} />
      <TransfersView />
    </>
  )
}
