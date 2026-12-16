import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Listings" }

export default function ListingsPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Listings" description="Access — Listings." />
      {/* Future implementation (SL-PG-PROVIDER-106): <ListingsContent /> */}
    </Container>
  )
}
