import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Reconciliation" }

export default function IntegrationsReconciliationPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Reconciliation"
        description="Connect — Reconciliation."
      />
      {/* Future implementation (SL-PG-PROVIDER-095): <IntegrationsReconciliationContent /> */}
    </Container>
  )
}
