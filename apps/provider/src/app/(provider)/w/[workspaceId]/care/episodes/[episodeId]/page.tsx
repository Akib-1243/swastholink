import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Episodes detail" }

export default function CareEpisodesDetailPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Episodes detail"
        description="Care — Episodes detail."
      />
      {/* Future implementation (SL-PG-PROVIDER-034): <CareEpisodesDetailContent /> */}
    </Container>
  )
}
