import { Profile } from "@/features/workspace/patients"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Patient profile" }

export default function PatientProfilePage() {
  return (
    <>
      <PageHeader
        title="Patient profile"
        description="Identity, contact information and record overview."
      />
      <Profile />
    </>
  )
}
