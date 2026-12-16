import type { ReactNode } from "react"
import { PatientDetailHeader } from "@/features/patient-management"

export default async function PatientLayout({
  children,
  params,
}: {
  readonly children: ReactNode
  readonly params: Promise<{ workspaceId: string; patientId: string }>
}) {
  const { workspaceId, patientId } = await params

  return (
    <div className="space-y-6">
      <PatientDetailHeader workspaceId={workspaceId} patientId={patientId} />
      {children}
    </div>
  )
}
