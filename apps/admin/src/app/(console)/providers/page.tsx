import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Providers" }

export default function ProvidersPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Providers" description="Manage providers." />
      {/* Future implementation (SL-PG-ADMIN-077): <ProvidersContent /> */}
    </Container>
  )
}
