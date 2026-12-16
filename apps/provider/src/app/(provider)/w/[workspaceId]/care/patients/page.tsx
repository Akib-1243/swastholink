import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Patients" }

export default function CarePatientsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Patients" description="Care — Patients." />
      {/* Future implementation (SL-PG-PROVIDER-038): <CarePatientsContent /> */}
    </Container>
  )
}
