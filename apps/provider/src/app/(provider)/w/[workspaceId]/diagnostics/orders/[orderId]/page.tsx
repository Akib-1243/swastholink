import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { DiagnosticOrderDetails } from "@/features/diagnostics"

export const metadata: Metadata = { title: "Order details" }

export default async function DiagnosticOrderPage({
  params,
}: {
  readonly params: Promise<{ orderId: string }>
}) {
  const { orderId } = await params

  return (
    <>
      <PageHeader
        title="Order details"
        description="The test, its specimen and its progress."
      />
      <DiagnosticOrderDetails orderId={orderId} />
    </>
  )
}
