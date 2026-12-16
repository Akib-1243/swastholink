import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Graph" }

export default function HealthGraphPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Graph" description="Health — Graph." />
      {/* Future implementation (SL-PG-PORTAL-043): <HealthGraphContent /> */}
    </Container>
  )
}
