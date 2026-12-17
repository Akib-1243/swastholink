import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { FictionalAssistant, ClinicalSummary } from "@/features/intelligence"

export const metadata: Metadata = { title: "Clinical summary" }

export default async function ClinicalSummaryPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  return (
    <>
      <PageHeader
        title="Clinical summary"
        description="Review a fictional summary against its sources. No patient data is used."
      />
      <FictionalAssistant
        workspace={workspaceId}
        initial="clinical_intelligence"
      />
      <ClinicalSummary />
    </>
  )
}
