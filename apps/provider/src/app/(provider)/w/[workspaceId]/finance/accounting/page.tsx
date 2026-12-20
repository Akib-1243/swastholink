import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { FinanceAccountingView } from "@/features/finance"

export const metadata: Metadata = { title: "Accounting" }

export default function FinanceAccountingPage() {
  return (
    <>
      <PageHeader
        title={"Accounting"}
        description={"Accounting periods and their close."}
      />
      <FinanceAccountingView />
    </>
  )
}
