import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Queues" }

export default function QueuesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Queues" description="Provider — Queues." />
      {/* Future implementation (SL-PG-PROVIDER-146): <QueuesContent /> */}
    </Container>
  )
}
