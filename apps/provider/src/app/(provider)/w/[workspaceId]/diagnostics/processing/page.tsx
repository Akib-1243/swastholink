import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Processing" }

export default function DiagnosticsProcessingPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Processing" description="Provider — Processing." />
      {/* Future implementation (SL-PG-PROVIDER-065): <DiagnosticsProcessingContent /> */}
    </Container>
  )
}
