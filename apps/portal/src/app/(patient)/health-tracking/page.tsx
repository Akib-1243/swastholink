import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Health Tracking" }

export default function HealthTrackingPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Health Tracking"
        description="Health — Health Tracking."
      />
      {/* Future implementation (SL-PG-PORTAL-029): <HealthTrackingContent /> */}
    </Container>
  )
}
