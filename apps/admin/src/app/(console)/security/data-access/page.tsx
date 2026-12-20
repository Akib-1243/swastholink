import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { SecurityDataAccessView } from "@/features/security"

export const metadata: Metadata = { title: "Data Access" }

export default function SecurityDataAccessPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Data Access"}
        description={"Access grants that allow records to be shared."}
      />
      <QueryProvider>
        <SecurityDataAccessView />
      </QueryProvider>
    </Container>
  )
}
