import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Supply" }

export default function SupplyPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Supply" description="Manage supply." />
      {/* Future implementation (SL-PG-PROVIDER-167): <SupplyContent /> */}
    </Container>
  )
}
