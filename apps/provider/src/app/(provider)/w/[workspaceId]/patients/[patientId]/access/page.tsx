import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PatientAccessDetails } from "@/features/patient-connections"

export const metadata: Metadata = { title: "Patient access" }

export default function PatientAccessPage() {
  return (
    <>
      <PageHeader
        title="Patient access"
        description="Who can open this record, and who has opened it."
      />
      <PatientAccessDetails />
    </>
  )
}
