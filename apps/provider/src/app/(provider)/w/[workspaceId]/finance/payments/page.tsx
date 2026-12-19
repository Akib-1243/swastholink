import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { FinancePaymentsView } from "@/features/finance"

export const metadata: Metadata = { title: "Payments" }

export default function FinancePaymentsPage() {
  return (
    <>
      <PageHeader title={"Payments"} description={"Incoming and outgoing payments."} />
      <FinancePaymentsView />
    </>
  )
}
