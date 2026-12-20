import type { Metadata } from "next"
import {
  PatientChartHeader,
  PatientProfilePanel,
} from "@/features/patient-records"

export const metadata: Metadata = { title: "Patient profile" }

export default async function PatientProfilePage({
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
        active="profile"
      />
      <PatientProfilePanel workspaceId={workspaceId} patientId={patientId} />
    </div>
  )
}
