import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Requests" }

export default function ProvidersRequestsPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Requests" description="Connections — Requests." />
      {/* Future implementation (SL-PG-PORTAL-083): <ProvidersRequestsContent /> */}
    </Container>
  )
}
