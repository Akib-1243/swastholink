import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { InpatientView } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Inpatient" }

export default function InpatientPage() {
  return (
    <>
      <PageHeader title={"Inpatient"} description={"Inpatient stays, wards and beds."} />
      <InpatientView />
    </>
  )
}
