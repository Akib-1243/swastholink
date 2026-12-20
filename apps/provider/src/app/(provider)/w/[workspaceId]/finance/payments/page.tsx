import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PaymentBoard } from "@/features/finance"

export const metadata: Metadata = { title: "Payments" }

export default function FinancePaymentsPage() {
  return (
    <>
      <PageHeader
        title="Payments"
        description="Payment intents against invoices, and what the gateway has confirmed."
      />
      <PaymentBoard />
    </>
  )
}
