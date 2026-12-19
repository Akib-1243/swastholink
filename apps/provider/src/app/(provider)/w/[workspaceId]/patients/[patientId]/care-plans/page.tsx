import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PatientCarePlansView } from "@/features/patient-records"

export const metadata: Metadata = { title: "Care Plans" }

export default function PatientCarePlansPage() {
  return (
    <>
      <PageHeader title="Care Plans" description="Care plans held for this patient." />
      <PatientCarePlansView />
    </>
  )
}
