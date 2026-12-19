import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PatientDocumentsView } from "@/features/patient-records"

export const metadata: Metadata = { title: "Documents" }

export default function PatientDocumentsPage() {
  return (
    <>
      <PageHeader title="Documents" description="Clinical documents held for this patient." />
      <PatientDocumentsView />
    </>
  )
}
