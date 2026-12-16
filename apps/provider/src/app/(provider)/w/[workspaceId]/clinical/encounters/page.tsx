import { Button } from "@swastholink/ui/components/button"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { EncounterList } from "@/features/clinical-records"

export const metadata: Metadata = { title: "Encounters" }

export default function EncountersPage() {
  return (
    <>
      <PageHeader
        title="Encounters"
        description="Consultations and care episodes."
        actions={<Button disabled>New encounter</Button>}
      />
      <EncounterList />
    </>
  )
}
