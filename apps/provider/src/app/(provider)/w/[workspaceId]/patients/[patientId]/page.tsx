import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Patients detail" }

export default function PatientsDetailPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Patients detail"
        description="Care — Patients detail."
      />
      {/* Future implementation (SL-PG-PROVIDER-117): <PatientsDetailContent /> */}
    </Container>
  )
}
