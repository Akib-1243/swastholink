import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { EncounterChart } from "@/features/clinical-records"

export const metadata: Metadata = { title: "Encounter details" }

interface Props {
  readonly params: Promise<{ workspaceId: string; encounterId: string }>
}

export default async function EncounterPage({ params }: Props) {
  const { workspaceId, encounterId } = await params

  return (
    <>
      <PageHeader
        title="Encounter"
        description="Document this visit, then complete it."
      />

      <EncounterChart workspaceId={workspaceId} encounterId={encounterId} />
    </>
  )
}
