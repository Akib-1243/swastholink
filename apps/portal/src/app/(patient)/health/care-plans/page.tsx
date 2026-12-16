import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Care Plans" }

export default function HealthCarePlansPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Care Plans" description="Health — Care Plans." />
      {/* Future implementation (SL-PG-PORTAL-036): <HealthCarePlansContent /> */}
    </Container>
  )
}
