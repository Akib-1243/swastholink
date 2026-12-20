import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SupplyRequisitionsView } from "@/features/supply"

export const metadata: Metadata = { title: "Requisitions" }

export default function SupplyRequisitionsPage() {
  return (
    <>
      <PageHeader
        title={"Requisitions"}
        description={"Internal requests for stock."}
      />
      <SupplyRequisitionsView />
    </>
  )
}
