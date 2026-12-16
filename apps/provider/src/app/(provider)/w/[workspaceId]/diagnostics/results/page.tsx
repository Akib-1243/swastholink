import { Button } from "@swastholink/ui/components/button"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { GuidanceCard } from "@/components/shared/guidance-card"
import { DiagnosticResultList } from "@/features/diagnostics"

export const metadata: Metadata = { title: "Diagnostic results" }

export default function DiagnosticResultsPage() {
  return (
    <>
      <PageHeader
        title="Diagnostic results"
        description="Findings and their review status."
        actions={
          <Button variant="outline" disabled>
            Export results
          </Button>
        }
      />
      <DiagnosticResultList />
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
