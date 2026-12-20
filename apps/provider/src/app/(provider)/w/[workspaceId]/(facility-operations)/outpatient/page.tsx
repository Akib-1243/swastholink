import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { OutpatientView } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Outpatient" }

export default function OutpatientPage() {
  return (
    <>
      <PageHeader
        title={"Outpatient"}
        description={"Outpatient visits and their outcome."}
      />
      <OutpatientView />
    </>
  )
}
