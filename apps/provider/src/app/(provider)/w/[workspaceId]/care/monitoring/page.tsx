import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Monitoring" }

export default function CareMonitoringPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Monitoring" description="Care — Monitoring." />
      {/* Future implementation (SL-PG-PROVIDER-037): <CareMonitoringContent /> */}
    </Container>
  )
}
