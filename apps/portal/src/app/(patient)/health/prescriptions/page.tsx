import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Prescriptions" }

export default function HealthPrescriptionsPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Prescriptions" description="Health — Prescriptions." />
      {/* Future implementation (SL-PG-PORTAL-053): <HealthPrescriptionsContent /> */}
    </Container>
  )
}
