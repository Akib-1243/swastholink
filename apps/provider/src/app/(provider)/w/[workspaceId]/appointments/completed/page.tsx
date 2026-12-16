import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Completed" }

export default function AppointmentsCompletedPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Completed" description="Provider — Completed." />
      {/* Future implementation (SL-PG-PROVIDER-016): <AppointmentsCompletedContent /> */}
    </Container>
  )
}
