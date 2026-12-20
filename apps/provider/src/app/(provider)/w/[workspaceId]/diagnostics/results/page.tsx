import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ResultBoard } from "@/features/diagnostics"

export const metadata: Metadata = { title: "Diagnostic results" }

export default async function ResultsPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params

  return (
    <>
      <PageHeader
        title="Diagnostic results"
        description="Reports recorded in this workspace. Open an order to record one."
      />
      <ResultBoard workspaceId={workspaceId} />
    </>
  )
}
