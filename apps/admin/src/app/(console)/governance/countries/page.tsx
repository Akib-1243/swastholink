import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { GovernanceCountriesView } from "@/features/governance"

export const metadata: Metadata = { title: "Countries" }

export default function GovernanceCountriesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Countries"}
        description={"Country master data used across the catalogs."}
      />
      <QueryProvider>
        <GovernanceCountriesView />
      </QueryProvider>
    </Container>
  )
}
