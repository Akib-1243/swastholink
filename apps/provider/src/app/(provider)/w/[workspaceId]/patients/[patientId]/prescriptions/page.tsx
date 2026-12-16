import { Records } from "@/features/workspace/records"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Prescriptions" }

export default function PatientPrescriptionsPage() {
  return (
    <>
      <PageHeader
        title="Prescriptions"
        description="Medication, dosage and prescription history."
      />
      <Records kind="prescriptions" />
    </>
  )
}
