import type { Metadata } from "next"
import {
  PatientChartHeader,
  PatientRecordList,
} from "@/features/patient-records"

export const metadata: Metadata = { title: "Clinical encounters" }

export default async function PatientEncountersPage({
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
        active="encounters"
      />
      <PatientRecordList
        workspaceId={workspaceId}
        patientId={patientId}
        resource="encounters"
        title="Encounters"
        description="Every visit documented for this patient in this workspace."
        emptyTitle="No encounters yet"
        emptyDescription="Start a visit from an appointment to open one."
        primaryKeys={["encounterType"]}
        secondaryKeys={["status"]}
      />
      <PatientRecordList
        workspaceId={workspaceId}
        patientId={patientId}
        resource="clinical-notes"
        title="Clinical notes"
        emptyTitle="No notes yet"
        emptyDescription="A note written during a visit will be listed here."
        primaryKeys={["body"]}
      />
    </div>
  )
}
