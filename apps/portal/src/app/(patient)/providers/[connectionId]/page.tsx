import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Providers detail" }

export default function ProviderConnectionDetailPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Providers detail"
        description="Connections — Providers detail."
      />
      {/* Future implementation (SL-PG-PORTAL-080): <ProviderConnectionDetailContent /> */}
    </Container>
  )
}
