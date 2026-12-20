import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ClinicalProceduresView } from "@/features/clinical-records"

export const metadata: Metadata = { title: "Procedures" }

export default function ClinicalProceduresPage() {
  return (
    <>
      <PageHeader
        title={"Procedures"}
        description={"Procedures recorded for patients."}
      />
      <ClinicalProceduresView />
    </>
  )
}
