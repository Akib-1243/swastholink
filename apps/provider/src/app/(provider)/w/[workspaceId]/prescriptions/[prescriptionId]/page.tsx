import { Button } from "@swastholink/ui/components/button"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { GuidanceCard } from "@/components/shared/guidance-card"
import { PrescriptionDetails } from "@/features/prescriptions"

export const metadata: Metadata = { title: "Prescription details" }

export default async function PrescriptionPage({
  params,
}: {
  readonly params: Promise<{ prescriptionId: string }>
}) {
  const { prescriptionId } = await params

  return (
    <>
      <PageHeader
        title="Prescription details"
        description="Medications, instructions and changes."
        actions={
          <div className="flex gap-2">
            <Button variant="outline" disabled>
              Print
            </Button>
            <Button disabled>Edit</Button>
          </div>
        }
      />
      <PrescriptionDetails prescriptionId={prescriptionId} />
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
