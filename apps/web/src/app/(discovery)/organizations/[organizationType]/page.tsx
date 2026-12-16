import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Organization Directory" }

export default function OrganizationTypePage() {
  return (
    <Container size="lg" className="space-y-6 py-8">
      <PageHeader
        title="Organization Directory"
        description="Discovery — Organization Directory."
      />
      {/* Future implementation (SL-PG-WEB-014): <OrganizationTypeContent /> */}
    </Container>
  )
}
