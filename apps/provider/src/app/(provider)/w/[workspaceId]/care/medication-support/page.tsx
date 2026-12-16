import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Medication Support" }

export default function CareMedicationSupportPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Medication Support"
        description="Care — Medication Support."
      />
      {/* Future implementation (SL-PG-PROVIDER-036): <CareMedicationSupportContent /> */}
    </Container>
  )
}
