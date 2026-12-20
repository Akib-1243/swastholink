import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { OrderBoard } from "@/features/diagnostics"

export const metadata: Metadata = { title: "Diagnostic orders" }

export default async function OrdersPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params

  return (
    <>
      <PageHeader
        title="Diagnostic orders"
        description="Tests ordered in this workspace, with the step each is waiting for."
      />
      <OrderBoard workspaceId={workspaceId} />
    </>
  )
}
