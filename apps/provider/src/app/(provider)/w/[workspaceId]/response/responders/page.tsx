import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Responders" }

export default function ResponseRespondersPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Responders" description="Response — Responders." />
      {/* Future implementation (SL-PG-PROVIDER-162): <ResponseRespondersContent /> */}
    </Container>
  )
}
