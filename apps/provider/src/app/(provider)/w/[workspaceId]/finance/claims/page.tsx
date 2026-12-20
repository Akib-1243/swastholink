import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { FinanceClaimsView } from "@/features/finance"

export const metadata: Metadata = { title: "Claims" }

export default function FinanceClaimsPage() {
  return (
    <>
      <PageHeader
        title={"Claims"}
        description={"Insurance and payer claims."}
      />
      <FinanceClaimsView />
    </>
  )
}
