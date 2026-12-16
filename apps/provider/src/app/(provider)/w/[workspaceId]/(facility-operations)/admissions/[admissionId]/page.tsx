import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Admissions detail" }

export default function AdmissionsDetailPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Admissions detail"
        description="Provider — Admissions detail."
      />
      {/* Future implementation (SL-PG-PROVIDER-010): <AdmissionsDetailContent /> */}
    </Container>
  )
}
