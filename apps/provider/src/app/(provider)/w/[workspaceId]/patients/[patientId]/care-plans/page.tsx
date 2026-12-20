import type { Metadata } from "next"
import { PatientCarePlansView } from "@/features/patient-records"
import {
  PatientChartHeader,
  PatientRecordList,
} from "@/features/patient-records"

export const metadata: Metadata = { title: "Care Plans" }

export default async function PatientCarePlansPage({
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
        active="care-plans"
      />
      <PatientCarePlansView />
      <PatientRecordList
        workspaceId={workspaceId}
        patientId={patientId}
        resource="clinical/care-plans"
        title="Care plans on the clinical record"
        description="A plan is activated, held, completed or cancelled — never edited in place."
        emptyTitle="No care plans yet"
        emptyDescription="A care plan written for this patient will be listed here."
        primaryKeys={["title"]}
        secondaryKeys={["status"]}
      />
    </div>
  )
}
