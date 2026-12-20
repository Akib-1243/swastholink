import type { Metadata } from "next"
import {
  PatientAccessPanel,
  PatientChartHeader,
} from "@/features/patient-records"

export const metadata: Metadata = { title: "Patient access" }

export default async function PatientAccessPage({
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
        active="access"
      />
      <PatientAccessPanel patientId={patientId} />
    </div>
  )
}
