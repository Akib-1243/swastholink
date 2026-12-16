import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Share detail" }

export default function SharedRecordPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Share detail" description="Sharing — Share detail." />
      {/* Future implementation (SL-PG-PORTAL-092): <SharedRecordContent /> */}
    </Container>
  )
}
