import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Charges" }

export default function BillingChargesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Charges" description="Finance — Charges." />
      {/* Future implementation (SL-PG-PROVIDER-022): <BillingChargesContent /> */}
    </Container>
  )
}
