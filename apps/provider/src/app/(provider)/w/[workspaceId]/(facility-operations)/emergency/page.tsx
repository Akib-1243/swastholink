import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { EmergencyView } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Emergency" }

export default function EmergencyPage() {
  return (
    <>
      <PageHeader
        title={"Emergency"}
        description={"Emergency visits and triage."}
      />
      <EmergencyView />
    </>
  )
}
