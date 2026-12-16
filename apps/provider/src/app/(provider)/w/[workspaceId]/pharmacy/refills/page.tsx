import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Refills" }

export default function PharmacyRefillsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Refills" description="Provider — Refills." />
      {/* Future implementation (SL-PG-PROVIDER-136): <PharmacyRefillsContent /> */}
    </Container>
  )
}
