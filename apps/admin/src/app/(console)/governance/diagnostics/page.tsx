import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Diagnostics" }

export default function GovernanceDiagnosticsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Diagnostics" description="Governance — Diagnostics." />
      {/* Future implementation (SL-PG-ADMIN-021): <GovernanceDiagnosticsContent /> */}
    </Container>
  )
}
