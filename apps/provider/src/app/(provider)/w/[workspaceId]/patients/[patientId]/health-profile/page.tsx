import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PatientHealthProfile } from "@/features/patient-management"

export const metadata: Metadata = { title: "Health profile" }

export default function PatientHealthProfilePage() {
  return (
    <>
      <PageHeader
        title="Health profile"
        description="Vitals, conditions, allergies and health history."
      />
      <PatientHealthProfile />
    </>
  )
}
