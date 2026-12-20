import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { InvoiceDetail } from "@/features/finance"

export const metadata: Metadata = { title: "Invoice" }

export default async function BillingInvoicesDetailPage({
  params,
}: {
  params: Promise<{ workspaceId: string; invoiceId: string }>
}) {
  const { invoiceId } = await params

  return (
    <>
      <PageHeader
        title="Invoice"
        description="The lines, the balance, and the two actions the server allows."
      />
      <InvoiceDetail invoiceId={invoiceId} />
    </>
  )
}
