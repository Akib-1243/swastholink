import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Complaints" }

export default function SupportComplaintsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Complaints" description="Support — Complaints." />
      {/* Future implementation (SL-PG-ADMIN-094): <SupportComplaintsContent /> */}
    </Container>
  )
}
