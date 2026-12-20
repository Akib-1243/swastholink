import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import {
  CatalogDetailsEditor,
  GovernanceTestsView,
} from "@/features/governance"

export const metadata: Metadata = { title: "Tests" }

export default function GovernanceTestsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Tests"}
        description={"Tests visible through the discovery catalogue."}
      />
      <QueryProvider>
        <GovernanceTestsView />
        <CatalogDetailsEditor kind="test" />
      </QueryProvider>
    </Container>
  )
}
