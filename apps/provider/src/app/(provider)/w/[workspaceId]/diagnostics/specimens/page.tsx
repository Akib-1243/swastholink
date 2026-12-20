import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { LaboratoryBoard, SpecimenBoard } from "@/features/diagnostics"

export const metadata: Metadata = { title: "Specimens and laboratory" }

export default async function SpecimensPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params

  return (
    <>
      <PageHeader
        title="Specimens and laboratory"
        description="Collect, receive and process each specimen, then start the laboratory work."
      />
      <div className="space-y-6">
        <SpecimenBoard workspaceId={workspaceId} />
        <LaboratoryBoard workspaceId={workspaceId} />
      </div>
    </>
  )
}
