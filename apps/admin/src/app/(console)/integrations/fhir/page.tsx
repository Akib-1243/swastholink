import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import {
  IntegrationsFhirView,
  ShrConnectorView,
} from "@/features/interoperability"

export const metadata: Metadata = { title: "FHIR" }

export default function IntegrationsFhirPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"FHIR"}
        description={
          "FHIR endpoints connected to the platform, including the outbound national record connector."
        }
      />
      <QueryProvider>
        <IntegrationsFhirView />
        <ShrConnectorView />
      </QueryProvider>
    </Container>
  )
}
