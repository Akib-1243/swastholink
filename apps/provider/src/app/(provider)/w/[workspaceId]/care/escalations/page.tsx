import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Escalations" }

export default function CareEscalationsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Escalations" description="Care — Escalations." />
      {/* Future implementation (SL-PG-PROVIDER-035): <CareEscalationsContent /> */}
    </Container>
  )
}
