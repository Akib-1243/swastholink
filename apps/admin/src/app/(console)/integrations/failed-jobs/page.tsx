import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { IntegrationsFailedJobsView } from "@/features/interoperability"

export const metadata: Metadata = { title: "Failed Jobs" }

export default function IntegrationsFailedJobsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Failed Jobs"}
        description={"Exchanges that failed and may need a retry."}
      />
      <QueryProvider>
        <IntegrationsFailedJobsView />
      </QueryProvider>
    </Container>
  )
}
