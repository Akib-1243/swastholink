import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Specialties" }

export default function HealthcareSpecialtiesPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Specialties" description="Discovery — Specialties." />
      {/* Future implementation (SL-PG-PORTAL-065): <HealthcareSpecialtiesContent /> */}
    </Container>
  )
}
