import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { SecurityAdminUsersView } from "@/features/security"

export const metadata: Metadata = { title: "Admin Users" }

export default function SecurityAdminUsersPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Admin Users"}
        description={"Accounts with administrative roles on the platform."}
      />
      <QueryProvider>
        <SecurityAdminUsersView />
      </QueryProvider>
    </Container>
  )
}
