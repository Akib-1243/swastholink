import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Messages" }

export default function MessagesPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Messages" description="Communication — Messages." />
      {/* Future implementation (SL-PG-PORTAL-072): <MessagesContent /> */}
    </Container>
  )
}
