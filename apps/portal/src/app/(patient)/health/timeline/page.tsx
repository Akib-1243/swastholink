import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Timeline" }

export default function HealthTimelinePage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Timeline" description="Health — Timeline." />
      {/* Future implementation (SL-PG-PORTAL-058): <HealthTimelineContent /> */}
    </Container>
  )
}
