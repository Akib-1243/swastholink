import { Records } from "@/features/workspace/records"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Encounters" }

export default function EncountersPage() {
  return (
    <>
      <PageHeader
        title="Encounters"
        description="Consultations and care episodes."
      />
      <Records kind="encounters" />
    </>
  )
}
