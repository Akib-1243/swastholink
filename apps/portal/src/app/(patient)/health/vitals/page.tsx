import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Vitals" }

export default function HealthVitalsPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Vitals" description="Health — Vitals." />
      {/* Future implementation (SL-PG-PORTAL-059): <HealthVitalsContent /> */}
    </Container>
  )
}
