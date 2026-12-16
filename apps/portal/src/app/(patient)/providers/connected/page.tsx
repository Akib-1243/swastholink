import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Connected" }

export default function ProvidersConnectedPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Connected" description="Connections — Connected." />
      {/* Future implementation (SL-PG-PORTAL-082): <ProvidersConnectedContent /> */}
    </Container>
  )
}
