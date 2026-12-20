import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PrescriptionsOverview } from "@/features/prescriptions"

export const metadata: Metadata = { title: "Prescriptions" }

export default async function PrescriptionsPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params

  return (
    <>
      <PageHeader
        title="Prescriptions"
        description="Prescriptions signed in this workspace. Open a patient's chart to write one."
      />
      <PrescriptionsOverview workspaceId={workspaceId} />
    </>
  )
}
