import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Tickets detail" }

export default function SupportTicketsDetailPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Tickets detail"
        description="Support — Tickets detail."
      />
      {/* Future implementation (SL-PG-ADMIN-098): <SupportTicketsDetailContent /> */}
    </Container>
  )
}
