import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Tests detail" }

export default function TestDetailPage() {
  return (
    <Container size="lg" className="space-y-6 py-8">
      <PageHeader
        title="Tests detail"
        description="Discovery — Tests detail."
      />
      {/* Future implementation (SL-PG-WEB-030): <TestDetailContent /> */}
    </Container>
  )
}
