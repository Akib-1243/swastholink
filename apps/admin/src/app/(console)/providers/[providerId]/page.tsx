import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Providers detail" }

export default function ProvidersDetailPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Providers detail"
        description="Providers — Providers detail."
      />
      {/* Future implementation (SL-PG-ADMIN-078): <ProvidersDetailContent /> */}
    </Container>
  )
}
