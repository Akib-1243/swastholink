import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PatientTimeline } from "@/features/patient-management"

export const metadata: Metadata = { title: "Clinical timeline" }

export default function PatientTimelinePage() {
  return (
    <>
      <PageHeader
        title="Clinical timeline"
        description="Care events and record changes, by date."
      />
      <PatientTimeline />
    </>
  )
}
