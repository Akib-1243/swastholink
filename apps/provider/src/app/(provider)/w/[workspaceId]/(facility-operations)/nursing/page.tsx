import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NursingView } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Nursing" }

export default function NursingPage() {
  return (
    <>
      <PageHeader
        title={"Nursing"}
        description={"Nursing notes recorded for patients."}
      />
      <NursingView />
    </>
  )
}
