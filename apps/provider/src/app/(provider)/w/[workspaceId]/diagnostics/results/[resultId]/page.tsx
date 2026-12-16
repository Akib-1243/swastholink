import { Records } from "@/features/workspace/records"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { GuidanceCard } from "@/components/shared/guidance-card"

export const metadata: Metadata = { title: "Result details" }

export default function DiagnosticResultPage() {
  return (
    <>
      <PageHeader
        title="Result details"
        description="Findings, reference ranges and reviews."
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
