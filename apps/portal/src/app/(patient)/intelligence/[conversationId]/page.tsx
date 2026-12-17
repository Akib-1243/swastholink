import { FictionalAssistant } from "@/features/intelligence"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Intelligence detail" }

export default async function IntelligenceDetailPage({
  params,
}: {
  params: Promise<{ conversationId: string }>
}) {
  const { conversationId } = await params
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Intelligence detail"
        description="Use fixed fictional examples only. Review every answer against its sources."
      />
      <FictionalAssistant initialId={conversationId} />
    </Container>
  )
}
