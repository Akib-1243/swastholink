import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Resources" }

export default function WorkspaceResourcesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Resources" description="Manage resources." />
      {/* Future implementation (SL-PG-PROVIDER-196): <WorkspaceResourcesContent /> */}
    </Container>
  )
}
