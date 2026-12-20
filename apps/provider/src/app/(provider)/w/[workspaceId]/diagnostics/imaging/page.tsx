import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { DiagnosticsImagingView } from "@/features/diagnostics"

export const metadata: Metadata = { title: "Imaging" }

export default function DiagnosticsImagingPage() {
  return (
    <>
      <PageHeader
        title={"Imaging"}
        description={"Imaging studies and their progress."}
      />
      <DiagnosticsImagingView />
    </>
  )
}
