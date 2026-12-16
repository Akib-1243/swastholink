import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Episodes" }

export default function CareEpisodesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Episodes" description="Care — Episodes." />
      {/* Future implementation (SL-PG-PROVIDER-033): <CareEpisodesContent /> */}
    </Container>
  )
}
