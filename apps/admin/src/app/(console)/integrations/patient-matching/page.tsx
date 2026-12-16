import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Patient Matching" }

export default function IntegrationsPatientMatchingPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Patient Matching"
        description="Interoperability — Patient Matching."
      />
      {/* Future implementation (SL-PG-ADMIN-041): <IntegrationsPatientMatchingContent /> */}
    </Container>
  )
}
