import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Overview" }

export default function HealthOverviewPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Overview" description="Health — Overview." />
      {/* Future implementation (SL-PG-PORTAL-051): <HealthOverviewContent /> */}
    </Container>
  )
}
