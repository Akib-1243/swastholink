import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { DischargeBoard } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Discharge" }

export default async function DischargePage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params

  return (
    <>
      <PageHeader
        title="Discharge"
        description="The summary written before a patient leaves, and its approval."
      />
      <DischargeBoard workspaceId={workspaceId} />
    </>
  )
}
