import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Pending" }

export default function ProvidersPendingPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Pending" description="Providers — Pending." />
      {/* Future implementation (SL-PG-ADMIN-079): <ProvidersPendingContent /> */}
    </Container>
  )
}
