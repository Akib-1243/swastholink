import { FictionalAssistant } from "@/features/intelligence"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "History" }

export default async function IntelligenceHistoryPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="History"
        description="Use fixed fictional examples only. Review every answer against its sources."
      />
      <FictionalAssistant workspace={workspaceId} />
    </Container>
  )
}
