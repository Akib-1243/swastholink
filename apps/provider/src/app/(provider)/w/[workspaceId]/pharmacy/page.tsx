import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Pharmacy" }

export default function PharmacyPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Pharmacy" description="Provider — Pharmacy." />
      {/* Future implementation (SL-PG-PROVIDER-132): <PharmacyContent /> */}
    </Container>
  )
}
