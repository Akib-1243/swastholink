import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Consultations detail" }

export default function ConsultationDetailPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Consultations detail"
        description="Consultations — Consultations detail."
      />
      {/* Future implementation (SL-PG-PORTAL-014): <ConsultationDetailContent /> */}
    </Container>
  )
}
