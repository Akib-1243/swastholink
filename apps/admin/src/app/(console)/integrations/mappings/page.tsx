import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { IntegrationsMappingsView } from "@/features/interoperability"

export const metadata: Metadata = { title: "Mappings" }

export default function IntegrationsMappingsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Mappings"}
        description={"Field mappings used by the integration gateway."}
      />
      <QueryProvider>
        <IntegrationsMappingsView />
      </QueryProvider>
    </Container>
  )
}
