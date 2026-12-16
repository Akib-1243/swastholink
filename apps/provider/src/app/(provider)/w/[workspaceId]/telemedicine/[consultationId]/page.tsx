import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Telemedicine detail" }

export default function TelemedicineDetailPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Telemedicine detail"
        description="Care — Telemedicine detail."
      />
      {/* Future implementation (SL-PG-PROVIDER-183): <TelemedicineDetailContent /> */}
    </Container>
  )
}
