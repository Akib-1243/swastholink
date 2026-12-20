import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import {
  CatalogDetailsEditor,
  GovernanceServicesView,
} from "@/features/governance"

export const metadata: Metadata = { title: "Services" }

export default function GovernanceServicesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Services"}
        description={"Services in the public service catalogue."}
      />
      <QueryProvider>
        <GovernanceServicesView />
        <CatalogDetailsEditor kind="service" />
      </QueryProvider>
    </Container>
  )
}
