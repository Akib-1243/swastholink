import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { FinanceReconciliationView } from "@/features/finance"

export const metadata: Metadata = { title: "Reconciliation" }

export default function FinanceReconciliationPage() {
  return (
    <>
      <PageHeader
        title={"Reconciliation"}
        description={"Matching statements to the ledger."}
      />
      <FinanceReconciliationView />
    </>
  )
}
