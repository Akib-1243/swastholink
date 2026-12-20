import type { Metadata } from "next"
import {
  PatientChartHeader,
  PatientRecordList,
} from "@/features/patient-records"

export const metadata: Metadata = { title: "Prescriptions" }

export default async function PatientPrescriptionsPage({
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
        active="prescriptions"
      />
      <PatientRecordList
        workspaceId={workspaceId}
        patientId={patientId}
        resource="prescriptions"
        title="Prescriptions"
        description="Newest first. Open the prescriptions board to cancel one that is unused."
        emptyTitle="No prescriptions yet"
        emptyDescription="Write one from a completed encounter."
        primaryKeys={["medication"]}
        secondaryKeys={["instructions"]}
      />
    </div>
  )
}
