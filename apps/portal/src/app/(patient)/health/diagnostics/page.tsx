import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Diagnostics" }

export default function HealthDiagnosticsPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Diagnostics" description="Health — Diagnostics." />
      {/* Future implementation (SL-PG-PORTAL-040): <HealthDiagnosticsContent /> */}
    </Container>
  )
}
