import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Services" }

export default function WorkspaceServicesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Services" description="Manage services." />
      {/* Future implementation (SL-PG-PROVIDER-198): <WorkspaceServicesContent /> */}
    </Container>
  )
}
