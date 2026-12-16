import { Orders, Records } from "@/features/workspace/records"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Diagnostics" }

export default function PatientDiagnosticsPage() {
  return (
    <>
      <PageHeader
        title="Diagnostics"
        description="Orders, reports and results. Check each result against the authorized report."
      />
      <Orders />
      <Records kind="diagnostic-results" />
    </>
  )
}
