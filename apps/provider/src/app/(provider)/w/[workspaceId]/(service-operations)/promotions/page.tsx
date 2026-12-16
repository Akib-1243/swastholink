import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Promotions" }

export default function PromotionsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Promotions" description="Access — Promotions." />
      {/* Future implementation (SL-PG-PROVIDER-144): <PromotionsContent /> */}
    </Container>
  )
}
