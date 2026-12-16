import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Report Analysis" }

export default function IntelligenceReportAnalysisPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Report Analysis"
        description="Intelligence — Report Analysis."
      />
      {/* Future implementation (SL-PG-PORTAL-071): <IntelligenceReportAnalysisContent /> */}
    </Container>
  )
}
