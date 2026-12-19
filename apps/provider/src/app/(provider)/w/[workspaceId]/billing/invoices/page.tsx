import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { BillingInvoicesView } from "@/features/billing"

export const metadata: Metadata = { title: "Invoices" }

export default function BillingInvoicesPage() {
  return (
    <>
      <PageHeader title={"Invoices"} description={"Issued invoices and their settlement."} />
      <BillingInvoicesView />
    </>
  )
}
