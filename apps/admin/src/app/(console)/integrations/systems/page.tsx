import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Systems" }

export default function IntegrationsSystemsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Systems" description="Interoperability — Systems." />
      {/* Future implementation (SL-PG-ADMIN-043): <IntegrationsSystemsContent /> */}
    </Container>
  )
}
