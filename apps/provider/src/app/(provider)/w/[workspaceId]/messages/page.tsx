import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Messages" }

export default function MessagesPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Messages" description="Connect — Messages." />
      {/* Future implementation (SL-PG-PROVIDER-108): <MessagesContent /> */}
    </Container>
  )
}
