import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PatientProfile } from "@/features/patient-management"

export const metadata: Metadata = { title: "Patient profile" }

export default function PatientProfilePage() {
  return (
    <>
      <PageHeader
        title="Patient profile"
        description="Identity, contact information and record overview."
      />
      <PatientProfile />
    </>
  )
}
