import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { AdmissionDetail } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Admission request" }

export default async function AdmissionPage({
  params,
}: {
  params: Promise<{ workspaceId: string; admissionId: string }>
}) {
  const { workspaceId, admissionId } = await params

  return (
    <>
      <PageHeader
        title="Admission request"
        description="One request, with the fields the hospital recorded."
      />
      <AdmissionDetail workspaceId={workspaceId} admissionId={admissionId} />
    </>
  )
}
