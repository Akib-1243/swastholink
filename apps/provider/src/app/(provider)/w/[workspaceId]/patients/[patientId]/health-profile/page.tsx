import type { Metadata } from "next"
import {
  PatientChartHeader,
  PatientHealthPanel,
} from "@/features/patient-records"

export const metadata: Metadata = { title: "Health profile" }

export default async function PatientHealthProfilePage({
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
        active="health"
      />
      <PatientHealthPanel workspaceId={workspaceId} patientId={patientId} />
    </div>
  )
}
