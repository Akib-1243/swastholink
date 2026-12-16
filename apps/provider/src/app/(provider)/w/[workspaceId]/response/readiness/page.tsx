import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Readiness" }

export default function ResponseReadinessPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Readiness" description="Response — Readiness." />
      {/* Future implementation (SL-PG-PROVIDER-159): <ResponseReadinessContent /> */}
    </Container>
  )
}
