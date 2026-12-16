import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Requests detail" }

export default function ResponseRequestsDetailPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Requests detail"
        description="Response — Requests detail."
      />
      {/* Future implementation (SL-PG-PROVIDER-161): <ResponseRequestsDetailContent /> */}
    </Container>
  )
}
