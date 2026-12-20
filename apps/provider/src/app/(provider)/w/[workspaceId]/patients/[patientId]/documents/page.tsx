import type { Metadata } from "next"
import { PatientDocumentsView } from "@/features/patient-records"
import { PatientChartHeader } from "@/features/patient-records"

export const metadata: Metadata = { title: "Documents" }

export default async function PatientDocumentsPage({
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
        active="documents"
      />
      <PatientDocumentsView />
    </div>
  )
}
