import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { TransferBoard } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Transfers" }

export default async function TransfersPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params

  return (
    <>
      <PageHeader
        title="Transfers"
        description="Moving a patient from one ward to another."
      />
      <TransferBoard workspaceId={workspaceId} />
    </>
  )
}
