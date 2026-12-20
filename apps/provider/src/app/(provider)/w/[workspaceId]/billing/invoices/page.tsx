import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { InvoiceBoard } from "@/features/finance"

export const metadata: Metadata = { title: "Invoices" }

export default function BillingInvoicesPage() {
  return (
    <>
      <PageHeader
        title="Invoices"
        description="What was billed, what was paid, and what is still owed."
      />
      <InvoiceBoard />
    </>
  )
}
