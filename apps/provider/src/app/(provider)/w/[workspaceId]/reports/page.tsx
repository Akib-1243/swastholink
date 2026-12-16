import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Reports" }

export default function ReportsPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Reports" description="Manage reports." />
      {/* Future implementation (SL-PG-PROVIDER-147): <ReportsContent /> */}
    </Container>
  )
}
