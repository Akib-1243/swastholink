import { Records } from "@/features/workspace/records"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Prescriptions" }

export default function PrescriptionsPage() {
  return (
    <>
      <PageHeader
        title="Prescriptions"
        description="Medication orders and their history."
      />
      <Records kind="prescriptions" />
    </>
  )
}
