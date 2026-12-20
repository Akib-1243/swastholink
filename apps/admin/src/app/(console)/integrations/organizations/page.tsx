import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { IntegrationsOrganizationsView } from "@/features/interoperability"

export const metadata: Metadata = { title: "Organizations" }

export default function IntegrationsOrganizationsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Organizations"}
        description={
          "External organizations exchanging data with the platform."
        }
      />
      <QueryProvider>
        <IntegrationsOrganizationsView />
      </QueryProvider>
    </Container>
  )
}
