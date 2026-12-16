import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Knowledge" }

export default function IntelligenceKnowledgePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Knowledge" description="Intelligence — Knowledge." />
      {/* Future implementation (SL-PG-PROVIDER-103): <IntelligenceKnowledgeContent /> */}
    </Container>
  )
}
