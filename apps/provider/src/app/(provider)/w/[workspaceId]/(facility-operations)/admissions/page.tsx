import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { AdmissionBoard } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Admissions" }

export default async function AdmissionsPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params

  return (
    <>
      <PageHeader
        title="Admissions"
        description="Requests to admit, and what each one is waiting for."
      />
      <AdmissionBoard workspaceId={workspaceId} />
    </>
  )
}
