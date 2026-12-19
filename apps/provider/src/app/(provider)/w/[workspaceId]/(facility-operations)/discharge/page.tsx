import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { DischargeView } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Discharge" }

export default function DischargePage() {
  return (
    <>
      <PageHeader title={"Discharge"} description={"Discharge summaries and their approval."} />
      <DischargeView />
    </>
  )
}
