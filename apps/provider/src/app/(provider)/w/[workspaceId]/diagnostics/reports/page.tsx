import { Records } from "@/features/workspace/records"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Diagnostic reports" }

export default function DiagnosticReportsPage() {
  return (
    <>
      <PageHeader
        title="Diagnostic reports"
        description="Reports from laboratory, imaging and pathology."
      />
      <Records kind="diagnostic-results" title="Diagnostic reports" />
    </>
  )
}
