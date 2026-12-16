import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Catalog" }

export default function PharmacyCatalogPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Catalog" description="Provider — Catalog." />
      {/* Future implementation (SL-PG-PROVIDER-133): <PharmacyCatalogContent /> */}
    </Container>
  )
}
