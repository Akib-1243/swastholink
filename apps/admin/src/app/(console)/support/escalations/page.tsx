import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Escalations" }

export default function SupportEscalationsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Escalations" description="Support — Escalations." />
      {/* Future implementation (SL-PG-ADMIN-096): <SupportEscalationsContent /> */}
    </Container>
  )
}
