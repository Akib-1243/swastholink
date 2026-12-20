import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { OrderDetail } from "@/features/diagnostics"

export const metadata: Metadata = { title: "Order" }

export default async function OrderPage({
  params,
}: {
  params: Promise<{ workspaceId: string; orderId: string }>
}) {
  const { workspaceId, orderId } = await params

  return (
    <>
      <PageHeader
        title="Order"
        description="The tests ordered, the specimen for each, and the cancel rule."
      />
      <OrderDetail workspaceId={workspaceId} orderId={orderId} />
    </>
  )
}
