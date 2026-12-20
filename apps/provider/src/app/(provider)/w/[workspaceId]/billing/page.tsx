import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { BillingHubView } from "@/features/billing"

export const metadata: Metadata = { title: "Billing" }

export default function BillingPage() {
  return (
    <>
      <PageHeader
        title={"Billing"}
        description={"Charges, estimates, invoices and pricing."}
      />
      <BillingHubView />
    </>
  )
}
