import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Payments" }

export default function PaymentsPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Payments" description="Billing — Payments." />
      {/* Future implementation (SL-PG-PORTAL-077): <PaymentsContent /> */}
    </Container>
  )
}
