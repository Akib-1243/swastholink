import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Dispensing" }

export default function PharmacyDispensingPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Dispensing" description="Provider — Dispensing." />
      {/* Future implementation (SL-PG-PROVIDER-134): <PharmacyDispensingContent /> */}
    </Container>
  )
}
