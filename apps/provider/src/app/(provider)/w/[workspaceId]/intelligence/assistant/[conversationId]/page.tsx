import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Assistant detail" }

export default function IntelligenceAssistantDetailPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Assistant detail"
        description="Intelligence — Assistant detail."
      />
      {/* Future implementation (SL-PG-PROVIDER-100): <IntelligenceAssistantDetailContent /> */}
    </Container>
  )
}
