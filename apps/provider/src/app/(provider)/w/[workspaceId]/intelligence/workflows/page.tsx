import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Workflows" }

export default function IntelligenceWorkflowsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Workflows" description="Intelligence — Workflows." />
      {/* Future implementation (SL-PG-PROVIDER-105): <IntelligenceWorkflowsContent /> */}
    </Container>
  )
}
