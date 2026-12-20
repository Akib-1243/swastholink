import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { IntegrationsHl7View } from "@/features/interoperability"

export const metadata: Metadata = { title: "HL7" }

export default function IntegrationsHl7Page() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"HL7"}
        description={"HL7 endpoints connected to the platform."}
      />
      <QueryProvider>
        <IntegrationsHl7View />
      </QueryProvider>
    </Container>
  )
}
