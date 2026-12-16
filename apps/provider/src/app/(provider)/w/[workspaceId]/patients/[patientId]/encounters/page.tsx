import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PatientEncounterList } from "@/features/patient-management"

export const metadata: Metadata = { title: "Clinical encounters" }

export default function PatientEncountersPage() {
  return (
    <>
      <PageHeader
        title="Clinical encounters"
        description="Consultations, visits and follow-ups."
      />
      <PatientEncounterList />
    </>
  )
}
