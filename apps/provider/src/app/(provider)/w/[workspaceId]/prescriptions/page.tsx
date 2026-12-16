import { Button } from "@swastholink/ui/components/button"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PrescriptionList } from "@/features/prescriptions"

export const metadata: Metadata = { title: "Prescriptions" }

export default function PrescriptionsPage() {
  return (
    <>
      <PageHeader
        title="Prescriptions"
        description="Medication orders and their history."
        actions={<Button disabled>New prescription</Button>}
      />
      <PrescriptionList />
    </>
  )
}
