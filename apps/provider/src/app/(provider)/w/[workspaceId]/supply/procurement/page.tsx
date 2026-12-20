import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SupplyProcurementView } from "@/features/supply"

export const metadata: Metadata = { title: "Procurement" }

export default function SupplyProcurementPage() {
  return (
    <>
      <PageHeader
        title={"Procurement"}
        description={"Procurement cases in progress."}
      />
      <SupplyProcurementView />
    </>
  )
}
