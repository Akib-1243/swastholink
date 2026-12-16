import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { EncounterDetails } from "@/features/clinical-records"

export const metadata: Metadata = { title: "Encounter details" }

export default async function EncounterPage({
  params,
}: {
  readonly params: Promise<{ encounterId: string }>
}) {
  const { encounterId } = await params

  return (
    <>
      <PageHeader
        title="Encounter details"
        description="The visit and its clinical documentation."
      />
      <EncounterDetails encounterId={encounterId} />
    </>
  )
}
