import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { FinanceHubView } from "@/features/finance"

export const metadata: Metadata = { title: "Finance" }

export default function FinancePage() {
  return (
    <>
      <PageHeader
        title={"Finance"}
        description={"Accounting, claims, payments and settlement."}
      />
      <FinanceHubView />
    </>
  )
}
