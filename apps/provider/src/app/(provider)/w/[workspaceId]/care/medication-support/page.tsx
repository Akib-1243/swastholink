import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { CareMedicationSupportView } from "@/features/care"

export const metadata: Metadata = { title: "Medication Support" }

export default function CareMedicationSupportPage() {
  return (
    <>
      <PageHeader
        title={"Medication Support"}
        description={"Support with taking medicines."}
      />
      <CareMedicationSupportView />
    </>
  )
}
