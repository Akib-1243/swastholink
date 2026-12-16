import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "History" }

export default function IntelligenceHistoryPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="History" description="Intelligence — History." />
      {/* Future implementation (SL-PG-PROVIDER-102): <IntelligenceHistoryContent /> */}
    </Container>
  )
}
