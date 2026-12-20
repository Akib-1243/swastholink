import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ReportsView } from "@/features/analytics"

export const metadata: Metadata = { title: "Reports" }

export default function ReportsPage() {
  return (
    <>
      <PageHeader
        title={"Reports"}
        description={"Generated analytics reports."}
      />
      <ReportsView />
    </>
  )
}
