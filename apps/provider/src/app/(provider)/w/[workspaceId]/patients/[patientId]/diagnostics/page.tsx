import type { Metadata } from "next"
import {
  PatientChartHeader,
  PatientRecordList,
} from "@/features/patient-records"

export const metadata: Metadata = { title: "Diagnostics" }

export default async function PatientDiagnosticsPage({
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
        active="diagnostics"
      />
      <PatientRecordList
        workspaceId={workspaceId}
        patientId={patientId}
        resource="diagnostic-orders"
        title="Test orders"
        description="Open an order from the diagnostics board to take its specimen and record the result."
        emptyTitle="No orders yet"
        emptyDescription="A test ordered for this patient will be listed here."
        primaryKeys={["testName"]}
        secondaryKeys={["priority", "status"]}
      />
      <PatientRecordList
        workspaceId={workspaceId}
        patientId={patientId}
        resource="diagnostic-results"
        title="Reports"
        description="Preliminary reports are labelled as such; only a final report answers its order."
        emptyTitle="No reports yet"
        emptyDescription="A report recorded against an order will be listed here."
        primaryKeys={["title"]}
        secondaryKeys={["conclusion", "reportStatus"]}
      />
    </div>
  )
}
