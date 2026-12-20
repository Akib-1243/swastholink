import type { Metadata } from "next"
import {
  PatientChartHeader,
  PatientTimelinePanel,
} from "@/features/patient-records"

export const metadata: Metadata = { title: "Clinical timeline" }

export default async function PatientTimelinePage({
  params,
}: {
  params: Promise<{ workspaceId: string; patientId: string }>
}) {
  const { workspaceId, patientId } = await params

  return (
    <div className="space-y-6">
      <PatientChartHeader
        workspaceId={workspaceId}
        patientId={patientId}
        active="timeline"
      />
      <PatientTimelinePanel patientId={patientId} />
    </div>
  )
}
