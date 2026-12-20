import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { BedBoard } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Beds" }

export default async function BedsPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params

  return (
    <>
      <PageHeader
        title="Beds"
        description="Who is in which bed, and which beds are free."
      />
      <BedBoard workspaceId={workspaceId} />
    </>
  )
}
