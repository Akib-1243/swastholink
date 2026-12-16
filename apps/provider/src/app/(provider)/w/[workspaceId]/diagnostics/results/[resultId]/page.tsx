import { Button } from "@swastholink/ui/components/button"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { GuidanceCard } from "@/components/shared/guidance-card"
import { DiagnosticResultDetails } from "@/features/diagnostics"

export const metadata: Metadata = { title: "Result details" }

export default async function DiagnosticResultPage({
  params,
}: {
  readonly params: Promise<{ resultId: string }>
}) {
  const { resultId } = await params

  return (
    <>
      <PageHeader
        title="Result details"
        description="Findings, reference ranges and reviews."
        actions={
          <Button variant="outline" disabled>
            Download report
          </Button>
        }
      />
      <DiagnosticResultDetails resultId={resultId} />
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
