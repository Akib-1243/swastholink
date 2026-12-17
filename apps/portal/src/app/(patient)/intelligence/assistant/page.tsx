import { FictionalAssistant } from "@/features/intelligence"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Assistant" }

export default function IntelligenceAssistantPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Assistant"
        description="Use fixed fictional examples only. Review every answer against its sources."
      />
      <FictionalAssistant />
    </Container>
  )
}
