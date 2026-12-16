import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Professionals detail" }

export default function ProfessionalDetailPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Professionals detail"
        description="Professionals — Professionals detail."
      />
      {/* Future implementation (SL-PG-ADMIN-071): <ProfessionalDetailContent /> */}
    </Container>
  )
}
