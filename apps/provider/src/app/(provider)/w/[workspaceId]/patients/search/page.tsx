import { Directory } from "@/features/workspace/patients"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Patient search" }

export default function PatientSearchPage() {
  return (
    <>
      <PageHeader
        title="Patient search"
        description="Find an existing patient record."
      />
      <Directory search />
    </>
  )
}
