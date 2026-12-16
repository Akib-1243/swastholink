import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Care Plans detail" }

export default function HealthCarePlansDetailPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Care Plans detail"
        description="Health — Care Plans detail."
      />
      {/* Future implementation (SL-PG-PORTAL-037): <HealthCarePlansDetailContent /> */}
    </Container>
  )
}
