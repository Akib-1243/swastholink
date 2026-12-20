import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SupplyPurchaseOrdersView } from "@/features/supply"

export const metadata: Metadata = { title: "Purchase Orders" }

export default function SupplyPurchaseOrdersPage() {
  return (
    <>
      <PageHeader
        title={"Purchase Orders"}
        description={"Orders sent to suppliers."}
      />
      <SupplyPurchaseOrdersView />
    </>
  )
}
