import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PracticeSpecialtiesView } from "@/features/practice"

export const metadata: Metadata = { title: "Specialties" }

export default function PracticeSpecialtiesPage() {
  return (
    <>
      <PageHeader
        title={"Specialties"}
        description={"Specialties linked to your practice."}
      />
      <PracticeSpecialtiesView />
    </>
  )
}
