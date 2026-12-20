import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { OrdersView } from "@/features/service-operations"

export const metadata: Metadata = { title: "Orders" }

export default function OrdersPage() {
  return (
    <>
      <PageHeader
        title={"Orders"}
        description={"Service orders placed with this workspace."}
      />
      <OrdersView />
    </>
  )
}
