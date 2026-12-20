import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { CareMonitoringView } from "@/features/care"

export const metadata: Metadata = { title: "Monitoring" }

export default function CareMonitoringPage() {
  return (
    <>
      <PageHeader
        title={"Monitoring"}
        description={"Readings recorded between visits."}
      />
      <CareMonitoringView />
    </>
  )
}
