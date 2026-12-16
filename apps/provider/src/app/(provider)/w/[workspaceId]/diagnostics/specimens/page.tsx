import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Specimens" }

export default function DiagnosticsSpecimensPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Specimens" description="Provider — Specimens." />
      {/* Future implementation (SL-PG-PROVIDER-069): <DiagnosticsSpecimensContent /> */}
    </Container>
  )
}
