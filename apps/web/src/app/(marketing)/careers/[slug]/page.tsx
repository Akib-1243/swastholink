import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Careers detail" }

export default function CareersDetailPage() {
  return (
    <Container size="lg" className="space-y-6 py-8">
      <PageHeader
        title="Careers detail"
        description="Marketing — Careers detail."
      />
      {/* Future implementation (SL-PG-WEB-004): <CareersDetailContent /> */}
    </Container>
  )
}
