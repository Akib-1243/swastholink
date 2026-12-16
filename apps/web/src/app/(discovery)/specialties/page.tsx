import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Specialties" }

export default function SpecialtiesPage() {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageHeader title="Specialties" description="Discovery — Specialties." />
      {/* Future implementation (SL-PG-WEB-026): <SpecialtiesContent /> */}
    </Container>
  )
}
