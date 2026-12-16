import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Beds" }

export default function BedsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Beds" description="Provider — Beds." />
      {/* Future implementation (SL-PG-PROVIDER-020): <BedsContent /> */}
    </Container>
  )
}
