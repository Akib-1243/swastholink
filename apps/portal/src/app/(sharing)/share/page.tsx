import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Share" }

export default function SharePage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Share" description="Sharing — Share." />
      {/* Future implementation (SL-PG-PORTAL-091): <ShareContent /> */}
    </Container>
  )
}
