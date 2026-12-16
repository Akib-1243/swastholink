import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Professionals" }

export default function HealthcareProfessionalsPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Professionals"
        description="Discovery — Professionals."
      />
      {/* Future implementation (SL-PG-PORTAL-063): <HealthcareProfessionalsContent /> */}
    </Container>
  )
}
