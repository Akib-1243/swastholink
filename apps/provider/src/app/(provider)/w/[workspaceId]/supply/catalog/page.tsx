import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Catalog" }

export default function SupplyCatalogPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Catalog" description="Supply — Catalog." />
      {/* Future implementation (SL-PG-PROVIDER-169): <SupplyCatalogContent /> */}
    </Container>
  )
}
