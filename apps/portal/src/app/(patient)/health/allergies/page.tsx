import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Allergies" }

export default function HealthAllergiesPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Allergies" description="Health — Allergies." />
      {/* Future implementation (SL-PG-PORTAL-035): <HealthAllergiesContent /> */}
    </Container>
  )
}
