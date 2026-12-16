import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Messages detail" }

export default function MessagesDetailPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Messages detail"
        description="Connect — Messages detail."
      />
      {/* Future implementation (SL-PG-PROVIDER-109): <MessagesDetailContent /> */}
    </Container>
  )
}
