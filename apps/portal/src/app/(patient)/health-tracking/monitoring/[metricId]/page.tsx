import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Monitoring detail" }

export default function HealthTrackingMonitoringDetailPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Monitoring detail"
        description="Health — Monitoring detail."
      />
      {/* Future implementation (SL-PG-PORTAL-033): <HealthTrackingMonitoringDetailContent /> */}
    </Container>
  )
}
