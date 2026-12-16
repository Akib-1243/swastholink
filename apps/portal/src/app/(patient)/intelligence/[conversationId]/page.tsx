import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Intelligence detail" }

export default function IntelligenceDetailPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Intelligence detail"
        description="Intelligence — Intelligence detail."
      />
      {/* Future implementation (SL-PG-PORTAL-069): <IntelligenceDetailContent /> */}
    </Container>
  )
}
