import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { FinancePayablesView } from "@/features/finance"

export const metadata: Metadata = { title: "Payables" }

export default function FinancePayablesPage() {
  return (
    <>
      <PageHeader
        title={"Payables"}
        description={"Amounts owed to suppliers."}
      />
      <FinancePayablesView />
    </>
  )
}
