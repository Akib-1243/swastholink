import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { WardBoard } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Wards" }

export default async function WardsPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params

  return (
    <>
      <PageHeader
        title="Wards"
        description="The wards of this facility and the beds in each."
      />
      <WardBoard workspaceId={workspaceId} />
    </>
  )
}
