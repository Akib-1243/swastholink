import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Preventive" }

export default function HealthTrackingPreventivePage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Preventive" description="Health — Preventive." />
      {/* Future implementation (SL-PG-PORTAL-034): <HealthTrackingPreventiveContent /> */}
    </Container>
  )
}
