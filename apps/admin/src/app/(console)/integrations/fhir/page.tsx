import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "FHIR" }

export default function IntegrationsFhirPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="FHIR" description="Interoperability — FHIR." />
      {/* Future implementation (SL-PG-ADMIN-036): <IntegrationsFhirContent /> */}
    </Container>
  )
}
