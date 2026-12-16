import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Messages detail" }

export default function MessagesDetailPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Messages detail"
        description="Communication — Messages detail."
      />
      {/* Future implementation (SL-PG-PORTAL-073): <MessagesDetailContent /> */}
    </Container>
  )
}
