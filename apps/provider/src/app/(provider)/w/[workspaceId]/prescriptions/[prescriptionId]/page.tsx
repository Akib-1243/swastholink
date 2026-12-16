import { Records } from "@/features/workspace/records"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { GuidanceCard } from "@/components/shared/guidance-card"

export const metadata: Metadata = { title: "Prescription details" }

export default function PrescriptionPage() {
  return (
    <>
      <PageHeader
        title="Prescription details"
        description="Medications, instructions and changes."
      />
      <Records kind="prescriptions" />
      <GuidanceCard
        title="Before you authorize a prescription"
        points={[
          {
            title: "Patient and allergies",
            description:
              "Confirm the patient and check known allergies and interactions.",
          },
          {
            title: "Medication",
            description: "Check the dosage, route, frequency and duration.",
          },
        ]}
      />
    </>
  )
}
