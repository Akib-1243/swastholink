import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Coverage" }

export default function ResponseCoveragePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Coverage"
        description="Response — Coverage."
      />
      {/* Future implementation (SL-PG-PROVIDER-152): <ResponseCoverageContent /> */}
    </Container>
  )
}
