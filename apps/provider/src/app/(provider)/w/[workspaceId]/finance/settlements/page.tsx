import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { FinanceSettlementsView } from "@/features/finance"

export const metadata: Metadata = { title: "Settlements" }

export default function FinanceSettlementsPage() {
  return (
    <>
      <PageHeader
        title={"Settlements"}
        description={"Settlement batches and reconciliation."}
      />
      <FinanceSettlementsView />
    </>
  )
}
