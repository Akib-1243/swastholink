import type { Metadata } from "next"
import { PatientChartHeader, PatientOverview } from "@/features/patient-records"

export const metadata: Metadata = { title: "Patient" }

export default async function PatientPage({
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
        active="overview"
      />
      <PatientOverview workspaceId={workspaceId} patientId={patientId} />
    </div>
  )
}
