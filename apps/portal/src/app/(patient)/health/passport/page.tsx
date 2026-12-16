import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Passport" }

export default function HealthPassportPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Passport" description="Health — Passport." />
      {/* Future implementation (SL-PG-PORTAL-052): <HealthPassportContent /> */}
    </Container>
  )
}
