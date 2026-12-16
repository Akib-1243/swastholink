import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Lab Reports" }

export default function HealthLabReportsPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Lab Reports" description="Health — Lab Reports." />
      {/* Future implementation (SL-PG-PORTAL-046): <HealthLabReportsContent /> */}
    </Container>
  )
}
