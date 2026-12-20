import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SupplyBatchesView } from "@/features/supply"

export const metadata: Metadata = { title: "Batches" }

export default function SupplyBatchesPage() {
  return (
    <>
      <PageHeader
        title={"Batches"}
        description={"Product batches and their release."}
      />
      <SupplyBatchesView />
    </>
  )
}
