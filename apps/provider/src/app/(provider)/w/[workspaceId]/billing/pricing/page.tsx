import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { BillingPricingView } from "@/features/billing"

export const metadata: Metadata = { title: "Pricing" }

export default function BillingPricingPage() {
  return (
    <>
      <PageHeader
        title={"Pricing"}
        description={"Service prices for this workspace."}
      />
      <BillingPricingView />
    </>
  )
}
