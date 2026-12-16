import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Services" }

export default function HealthcareServicesPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Services" description="Discovery — Services." />
      {/* Future implementation (SL-PG-PORTAL-064): <HealthcareServicesContent /> */}
    </Container>
  )
}
