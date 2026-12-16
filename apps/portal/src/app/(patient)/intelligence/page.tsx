import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Intelligence" }

export default function IntelligencePage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Intelligence" description="Manage intelligence." />
      {/* Future implementation (SL-PG-PORTAL-068): <IntelligenceContent /> */}
    </Container>
  )
}
