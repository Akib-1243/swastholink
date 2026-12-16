import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Careers" }

export default function CareersPage() {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageHeader title="Careers" description="Marketing — Careers." />
      {/* Future implementation (SL-PG-WEB-003): <CareersContent /> */}
    </Container>
  )
}
