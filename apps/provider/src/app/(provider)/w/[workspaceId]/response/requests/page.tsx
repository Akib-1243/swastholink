import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Requests" }

export default function ResponseRequestsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Requests" description="Response — Requests." />
      {/* Future implementation (SL-PG-PROVIDER-160): <ResponseRequestsContent /> */}
    </Container>
  )
}
