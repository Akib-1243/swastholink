import { FictionalAssistant } from "@/features/intelligence"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Workflows" }

export default async function IntelligenceWorkflowsPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Workflows"
        description="Review fictional examples only. No patient data is used."
      />
      <FictionalAssistant workspace={workspaceId} initial="workflows" />
    </Container>
  )
}
