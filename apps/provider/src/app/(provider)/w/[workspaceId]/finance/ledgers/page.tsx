import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { FinanceLedgersView } from "@/features/finance"

export const metadata: Metadata = { title: "Ledgers" }

export default function FinanceLedgersPage() {
  return (
    <>
      <PageHeader title={"Ledgers"} description={"Posted ledger entries."} />
      <FinanceLedgersView />
    </>
  )
}
