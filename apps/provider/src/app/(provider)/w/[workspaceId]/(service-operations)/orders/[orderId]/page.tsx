import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { OrderDetailView } from "@/features/service-operations"

export const metadata: Metadata = { title: "Orders detail" }

export default function OrdersDetailPage() {
  return (
    <>
      <PageHeader
        title={"Orders detail"}
        description={"One order with its facts and allowed actions."}
      />
      <OrderDetailView />
    </>
  )
}
