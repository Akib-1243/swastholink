import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Assistant" }

export default function IntelligenceAssistantPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Assistant" description="Intelligence — Assistant." />
      {/* Future implementation (SL-PG-PROVIDER-099): <IntelligenceAssistantContent /> */}
    </Container>
  )
}
