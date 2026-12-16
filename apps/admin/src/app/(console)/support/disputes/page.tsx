import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Disputes" }

export default function SupportDisputesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Disputes" description="Support — Disputes." />
      {/* Future implementation (SL-PG-ADMIN-095): <SupportDisputesContent /> */}
    </Container>
  )
}
