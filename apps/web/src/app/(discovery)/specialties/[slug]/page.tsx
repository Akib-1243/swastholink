import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Specialties detail" }

export default function SpecialtyDetailPage() {
  return (
    <Container size="lg" className="space-y-6 py-8">
      <PageHeader
        title="Specialties detail"
        description="Discovery — Specialties detail."
      />
      {/* Future implementation (SL-PG-WEB-027): <SpecialtyDetailContent /> */}
    </Container>
  )
}
