import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Marketplace" }

export default function OperationsMarketplacePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Marketplace" description="Operations — Marketplace." />
      {/* Future implementation (SL-PG-ADMIN-052): <OperationsMarketplaceContent /> */}
    </Container>
  )
}
