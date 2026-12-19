import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { FinanceRefundsView } from "@/features/finance"

export const metadata: Metadata = { title: "Refunds" }

export default function FinanceRefundsPage() {
  return (
    <>
      <PageHeader title={"Refunds"} description={"Refund requests and their status."} />
      <FinanceRefundsView />
    </>
  )
}
