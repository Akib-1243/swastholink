import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { UsersIdentitiesView } from "@/features/users"

export const metadata: Metadata = { title: "Identities" }

export default function UsersIdentitiesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Identities"}
        description={"Accounts registered on the platform."}
      />
      <QueryProvider>
        <UsersIdentitiesView />
      </QueryProvider>
    </Container>
  )
}
