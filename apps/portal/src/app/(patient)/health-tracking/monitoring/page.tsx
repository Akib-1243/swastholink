import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Monitoring" }

export default function HealthTrackingMonitoringPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Monitoring" description="Health — Monitoring." />
      {/* Future implementation (SL-PG-PORTAL-032): <HealthTrackingMonitoringContent /> */}
    </Container>
  )
}
