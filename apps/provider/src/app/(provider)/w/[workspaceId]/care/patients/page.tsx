import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { CarePatientsView } from "@/features/care"

export const metadata: Metadata = { title: "Patients" }

export default function CarePatientsPage() {
  return (
    <>
      <PageHeader
        title={"Patients"}
        description={"Patients receiving care in this workspace."}
      />
      <CarePatientsView />
    </>
  )
}
