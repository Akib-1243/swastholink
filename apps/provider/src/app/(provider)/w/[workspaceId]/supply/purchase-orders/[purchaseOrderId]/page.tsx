import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SupplyPurchaseOrderDetailView } from "@/features/supply"

export const metadata: Metadata = { title: "Purchase Orders detail" }

export default function SupplyPurchaseOrdersDetailPage() {
  return (
    <>
      <PageHeader
        title={"Purchase Orders detail"}
        description={"One purchase order with its facts and actions."}
      />
      <SupplyPurchaseOrderDetailView />
    </>
  )
}
