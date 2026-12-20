import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { FinanceRefundsView } from "@/features/finance"
import { RefundRequestForm } from "@/features/finance"

export const metadata: Metadata = { title: "Refunds" }

export default function FinanceRefundsPage() {
  return (
    <>
      <PageHeader
        title="Refunds"
        description="Requested, approved, then paid back. Only the last step moves money."
      />
      <div className="space-y-6">
        <RefundRequestForm />
        <FinanceRefundsView />
      </div>
    </>
  )
}
