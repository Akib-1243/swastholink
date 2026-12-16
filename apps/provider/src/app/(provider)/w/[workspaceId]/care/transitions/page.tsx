import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Transitions" }

export default function CareTransitionsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Transitions" description="Care — Transitions." />
      {/* Future implementation (SL-PG-PROVIDER-044): <CareTransitionsContent /> */}
    </Container>
  )
}
