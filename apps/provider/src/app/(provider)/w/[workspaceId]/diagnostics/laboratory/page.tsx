import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { DiagnosticsLaboratoryView } from "@/features/diagnostics"

export const metadata: Metadata = { title: "Laboratory" }

export default function DiagnosticsLaboratoryPage() {
  return (
    <>
      <PageHeader
        title={"Laboratory"}
        description={"Laboratory orders and their progress."}
      />
      <DiagnosticsLaboratoryView />
    </>
  )
}
