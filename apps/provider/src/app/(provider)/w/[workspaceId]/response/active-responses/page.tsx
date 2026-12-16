import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Active Responses" }

export default function ResponseActiveResponsesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Active Responses"
        description="Response — Active Responses."
      />
      {/* Future implementation (SL-PG-PROVIDER-150): <ResponseActiveResponsesContent /> */}
    </Container>
  )
}
