import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { FinanceReceivablesView } from "@/features/finance"

export const metadata: Metadata = { title: "Receivables" }

export default function FinanceReceivablesPage() {
  return (
    <>
      <PageHeader
        title={"Receivables"}
        description={"Amounts owed by patients and payers."}
      />
      <FinanceReceivablesView />
    </>
  )
}
