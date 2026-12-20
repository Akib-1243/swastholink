import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { BillingChargesView } from "@/features/billing"

export const metadata: Metadata = { title: "Charges" }

export default function BillingChargesPage() {
  return (
    <>
      <PageHeader
        title={"Charges"}
        description={"Line charges raised on patient accounts."}
      />
      <BillingChargesView />
    </>
  )
}
