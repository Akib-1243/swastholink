import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Organizations" }

export default function OrganizationsPage() {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageHeader
        title="Organizations"
        description="Discovery — Organizations."
      />
      {/* Future implementation (SL-PG-WEB-013): <OrganizationsContent /> */}
    </Container>
  )
}
