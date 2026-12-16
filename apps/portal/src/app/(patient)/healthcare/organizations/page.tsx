import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Organizations" }

export default function HealthcareOrganizationsPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Organizations"
        description="Discovery — Organizations."
      />
      {/* Future implementation (SL-PG-PORTAL-061): <HealthcareOrganizationsContent /> */}
    </Container>
  )
}
