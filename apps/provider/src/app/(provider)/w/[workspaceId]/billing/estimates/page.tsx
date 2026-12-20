import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { BillingEstimatesView } from "@/features/billing"

export const metadata: Metadata = { title: "Estimates" }

export default function BillingEstimatesPage() {
  return (
    <>
      <PageHeader
        title={"Estimates"}
        description={"Cost estimates shared before care."}
      />
      <BillingEstimatesView />
    </>
  )
}
