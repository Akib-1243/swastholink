import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Packages" }

export default function HealthcarePackagesPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Packages" description="Discovery — Packages." />
      {/* Future implementation (SL-PG-PORTAL-062): <HealthcarePackagesContent /> */}
    </Container>
  )
}
