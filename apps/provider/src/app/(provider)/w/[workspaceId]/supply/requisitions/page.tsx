import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Requisitions" }

export default function SupplyRequisitionsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Requisitions" description="Supply — Requisitions." />
      {/* Future implementation (SL-PG-PROVIDER-177): <SupplyRequisitionsContent /> */}
    </Container>
  )
}
