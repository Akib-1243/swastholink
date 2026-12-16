import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Incidents" }

export default function ResponseIncidentsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Incidents" description="Response — Incidents." />
      {/* Future implementation (SL-PG-PROVIDER-156): <ResponseIncidentsContent /> */}
    </Container>
  )
}
