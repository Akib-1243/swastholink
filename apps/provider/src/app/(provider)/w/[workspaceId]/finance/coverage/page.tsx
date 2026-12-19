import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { FinanceCoverageView } from "@/features/finance"

export const metadata: Metadata = { title: "Coverage" }

export default function FinanceCoveragePage() {
  return (
    <>
      <PageHeader title={"Coverage"} description={"Coverage rules and agreements."} />
      <FinanceCoverageView />
    </>
  )
}
