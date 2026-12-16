import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Support detail" }

export default function SupportDetailPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Support detail"
        description="Support — Support detail."
      />
      {/* Future implementation (SL-PG-PORTAL-094): <SupportDetailContent /> */}
    </Container>
  )
}
