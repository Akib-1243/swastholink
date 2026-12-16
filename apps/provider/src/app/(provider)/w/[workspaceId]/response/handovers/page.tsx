import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Handovers" }

export default function ResponseHandoversPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Handovers" description="Response — Handovers." />
      {/* Future implementation (SL-PG-PROVIDER-155): <ResponseHandoversContent /> */}
    </Container>
  )
}
