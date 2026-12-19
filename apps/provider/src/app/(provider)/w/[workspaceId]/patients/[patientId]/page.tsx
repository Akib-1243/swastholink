import type { Metadata } from "next"
import { redirect } from "next/navigation"

export const metadata: Metadata = { title: "Patient" }

export default async function PatientPage({
  params,
}: {
  params: Promise<{ workspaceId: string; patientId: string }>
}) {
  const { workspaceId, patientId } = await params
  redirect(
    `/w/${encodeURIComponent(workspaceId)}/patients/${encodeURIComponent(patientId)}/profile`
  )
}
