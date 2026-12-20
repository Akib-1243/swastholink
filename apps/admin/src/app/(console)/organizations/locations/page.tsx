import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { OrganizationsLocationsView } from "@/features/organizations"

export const metadata: Metadata = { title: "Locations" }

export default function OrganizationsLocationsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Locations"}
        description={"Platform locations available to organizations."}
      />
      <QueryProvider>
        <OrganizationsLocationsView />
      </QueryProvider>
    </Container>
  )
}
