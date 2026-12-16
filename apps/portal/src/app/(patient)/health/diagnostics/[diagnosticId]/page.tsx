import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Diagnostics detail" }

export default function HealthDiagnosticsDetailPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Diagnostics detail"
        description="Health — Diagnostics detail."
      />
      {/* Future implementation (SL-PG-PORTAL-041): <HealthDiagnosticsDetailContent /> */}
    </Container>
  )
}
