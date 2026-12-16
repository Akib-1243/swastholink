import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Hl7" }

export default function IntegrationsHl7Page() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Hl7" description="Interoperability — Hl7." />
      {/* Future implementation (SL-PG-ADMIN-037): <IntegrationsHl7Content /> */}
    </Container>
  )
}
