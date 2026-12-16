import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Help detail" }

export default function HelpDetailPage() {
  return (
    <Container size="lg" className="space-y-6 py-8">
      <PageHeader title="Help detail" description="Marketing — Help detail." />
      {/* Future implementation (SL-PG-WEB-009): <HelpDetailContent /> */}
    </Container>
  )
}
