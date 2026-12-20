import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { InpatientBoard } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Inpatient" }

export default async function InpatientPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params

  return (
    <>
      <PageHeader
        title="Inpatient"
        description="Patients currently admitted, and how each stay ends."
      />
      <InpatientBoard workspaceId={workspaceId} />
    </>
  )
}
