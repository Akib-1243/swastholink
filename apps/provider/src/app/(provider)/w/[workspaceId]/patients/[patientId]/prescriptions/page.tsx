import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PatientPrescriptionList } from "@/features/patient-management"

export const metadata: Metadata = { title: "Prescriptions" }

export default function PatientPrescriptionsPage() {
  return (
    <>
      <PageHeader
        title="Prescriptions"
        description="Medication, dosage and prescription history."
      />
      <PatientPrescriptionList />
    </>
  )
}
