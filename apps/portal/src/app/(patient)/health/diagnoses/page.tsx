import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Diagnoses" }

export default function HealthDiagnosesPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Diagnoses" description="Health — Diagnoses." />
      {/* Future implementation (SL-PG-PORTAL-039): <HealthDiagnosesContent /> */}
    </Container>
  )
}
