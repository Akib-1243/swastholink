import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Suppliers" }

export default function SupplySuppliersPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Suppliers" description="Supply — Suppliers." />
      {/* Future implementation (SL-PG-PROVIDER-179): <SupplySuppliersContent /> */}
    </Container>
  )
}
