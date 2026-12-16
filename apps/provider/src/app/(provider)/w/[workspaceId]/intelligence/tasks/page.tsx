import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Tasks" }

export default function IntelligenceTasksPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Tasks" description="Intelligence — Tasks." />
      {/* Future implementation (SL-PG-PROVIDER-104): <IntelligenceTasksContent /> */}
    </Container>
  )
}
