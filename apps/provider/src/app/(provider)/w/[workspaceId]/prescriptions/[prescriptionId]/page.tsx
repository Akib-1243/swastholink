import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PrescriptionDetail } from "@/features/prescriptions"

export const metadata: Metadata = { title: "Prescription" }

export default async function PrescriptionPage({
  params,
}: {
  params: Promise<{ workspaceId: string; prescriptionId: string }>
}) {
  const { workspaceId, prescriptionId } = await params

  return (
    <>
      <PageHeader
        title="Prescription"
        description="What was prescribed, for whom, and whether it still stands."
      />
      <PrescriptionDetail
        workspaceId={workspaceId}
        prescriptionId={prescriptionId}
      />
    </>
  )
}
