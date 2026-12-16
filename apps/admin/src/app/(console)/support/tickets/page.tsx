import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Tickets" }

export default function SupportTicketsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Tickets" description="Support — Tickets." />
      {/* Future implementation (SL-PG-ADMIN-097): <SupportTicketsContent /> */}
    </Container>
  )
}
