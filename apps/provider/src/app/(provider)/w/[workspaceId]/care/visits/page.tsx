import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Visits" }

export default function CareVisitsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Visits" description="Care — Visits." />
      {/* Future implementation (SL-PG-PROVIDER-045): <CareVisitsContent /> */}
    </Container>
  )
}
