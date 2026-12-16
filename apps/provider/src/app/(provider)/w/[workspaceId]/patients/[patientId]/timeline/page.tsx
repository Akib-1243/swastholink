import { Timeline } from "@/features/workspace/patients"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Clinical timeline" }

export default function PatientTimelinePage() {
  return (
    <>
      <PageHeader
        title="Clinical timeline"
        description="Care events and record changes, by date."
      />
      <Timeline />
    </>
  )
}
