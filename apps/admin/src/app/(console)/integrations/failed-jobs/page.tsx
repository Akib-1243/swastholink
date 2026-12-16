import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Failed Jobs" }

export default function IntegrationsFailedJobsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Failed Jobs"
        description="Interoperability — Failed Jobs."
      />
      {/* Future implementation (SL-PG-ADMIN-035): <IntegrationsFailedJobsContent /> */}
    </Container>
  )
}
