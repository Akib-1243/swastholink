import { Records } from "@/features/workspace/records"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Encounter details" }

export default function EncounterPage() {
  return (
    <>
      <PageHeader
        title="Encounter details"
        description="The visit and its clinical documentation."
      />
      <Records kind="encounters" />
    </>
  )
}
