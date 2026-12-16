import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Billing" }

export default function BillingPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Billing" description="Manage billing." />
      {/* Future implementation (SL-PG-PORTAL-007): <BillingContent /> */}
    </Container>
  )
}
