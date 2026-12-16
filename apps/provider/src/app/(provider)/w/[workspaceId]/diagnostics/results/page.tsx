import { Records } from "@/features/workspace/records"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { GuidanceCard } from "@/components/shared/guidance-card"

export const metadata: Metadata = { title: "Diagnostic results" }

export default function DiagnosticResultsPage() {
  return (
    <>
      <PageHeader
        title="Diagnostic results"
        description="Findings and their review status."
      />
      <Records kind="diagnostic-results" />
      <GuidanceCard
        title="Before you act on a result"
        points={[
          {
            title: "Context",
            description:
              "Review abnormal flags and reference ranges with the patient's condition in mind.",
          },
          {
            title: "Interpretation",
            description: "A qualified clinician interprets the result.",
          },
        ]}
      />
    </>
  )
}
