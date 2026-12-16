import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Conditions" }

export default function HealthConditionsPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Conditions" description="Health — Conditions." />
      {/* Future implementation (SL-PG-PORTAL-038): <HealthConditionsContent /> */}
    </Container>
  )
}
