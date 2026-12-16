import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Distribution" }

export default function SupplyDistributionPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Distribution" description="Supply — Distribution." />
      {/* Future implementation (SL-PG-PROVIDER-170): <SupplyDistributionContent /> */}
    </Container>
  )
}
