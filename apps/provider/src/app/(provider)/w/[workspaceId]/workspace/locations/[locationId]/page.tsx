import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Locations detail" }

export default function WorkspaceLocationsDetailPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Locations detail"
        description="Manage locations detail."
      />
      {/* Future implementation (SL-PG-PROVIDER-192): <WorkspaceLocationsDetailContent /> */}
    </Container>
  )
}
