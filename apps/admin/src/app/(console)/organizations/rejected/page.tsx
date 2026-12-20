import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { OrganizationsRejectedView } from "@/features/organizations"

export const metadata: Metadata = { title: "Rejected" }

export default function OrganizationsRejectedPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Rejected"}
        description={"Organization verification requests that were rejected."}
      />
      <QueryProvider>
        <OrganizationsRejectedView />
      </QueryProvider>
    </Container>
  )
}
