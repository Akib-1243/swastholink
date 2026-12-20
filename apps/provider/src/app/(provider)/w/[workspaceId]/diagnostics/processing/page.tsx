import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { DiagnosticsProcessingView } from "@/features/diagnostics"

export const metadata: Metadata = { title: "Processing" }

export default function DiagnosticsProcessingPage() {
  return (
    <>
      <PageHeader
        title={"Processing"}
        description={"Diagnostic processing jobs."}
      />
      <DiagnosticsProcessingView />
    </>
  )
}
