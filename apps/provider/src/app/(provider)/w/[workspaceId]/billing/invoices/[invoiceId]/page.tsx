import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { BillingInvoiceDetailView } from "@/features/billing"

export const metadata: Metadata = { title: "Invoices detail" }

export default function BillingInvoicesDetailPage() {
  return (
    <>
      <PageHeader title={"Invoices detail"} description={"One invoice with its facts and allowed actions."} />
      <BillingInvoiceDetailView />
    </>
  )
}
