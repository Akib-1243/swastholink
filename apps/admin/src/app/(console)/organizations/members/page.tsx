import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { OrganizationsMembersView } from "@/features/organizations"

export const metadata: Metadata = { title: "Members" }

export default function OrganizationsMembersPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Members"}
        description={"Workspace memberships across organizations."}
      />
      <QueryProvider>
        <OrganizationsMembersView />
      </QueryProvider>
    </Container>
  )
}
