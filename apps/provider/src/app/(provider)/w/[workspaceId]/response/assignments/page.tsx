import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Assignments" }

export default function ResponseAssignmentsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Assignments" description="Response — Assignments." />
      {/* Future implementation (SL-PG-PROVIDER-151): <ResponseAssignmentsContent /> */}
    </Container>
  )
}
