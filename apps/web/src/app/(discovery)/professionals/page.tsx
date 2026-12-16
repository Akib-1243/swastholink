import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Professionals" }

export default function ProfessionalsPage() {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageHeader
        title="Professionals"
        description="Discovery — Professionals."
      />
      {/* Future implementation (SL-PG-WEB-020): <ProfessionalsContent /> */}
    </Container>
  )
}
