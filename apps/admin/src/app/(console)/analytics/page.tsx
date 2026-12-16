import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Analytics" }

export default function AnalyticsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Analytics" description="Manage analytics." />
      {/* Future implementation (SL-PG-ADMIN-002): <AnalyticsContent /> */}
    </Container>
  )
}
