import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { DiagnosticReportList } from "@/features/diagnostics"

export const metadata: Metadata = { title: "Diagnostic reports" }

export default function DiagnosticReportsPage() {
  return (
    <>
      <PageHeader
        title="Diagnostic reports"
        description="Reports from laboratory, imaging and pathology."
      />
      <DiagnosticReportList />
    </>
  )
}
