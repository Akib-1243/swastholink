import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Documents detail" }

export default function DocumentDetailPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Documents detail"
        description="Records — Documents detail."
      />
      {/* Future implementation (SL-PG-PORTAL-018): <DocumentDetailContent /> */}
    </Container>
  )
}
