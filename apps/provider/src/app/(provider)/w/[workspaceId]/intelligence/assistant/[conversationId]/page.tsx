import { FictionalAssistant } from "@/features/intelligence"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Assistant detail" }

export default async function IntelligenceAssistantDetailPage({
  params,
}: {
  params: Promise<{ workspaceId: string; conversationId: string }>
}) {
  const { workspaceId, conversationId } = await params
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Assistant detail"
        description="Use fixed fictional examples only. Review every answer against its sources."
      />
      <FictionalAssistant workspace={workspaceId} initialId={conversationId} />
    </Container>
  )
}
