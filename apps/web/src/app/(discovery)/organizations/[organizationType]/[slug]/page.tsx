import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Organization Profile" }

export default function OrganizationProfilePage() {
  return (
    <Container size="lg" className="space-y-6 py-8">
      <PageHeader
        title="Organization Profile"
        description="Discovery — Organization Profile."
      />
      {/* Future implementation (SL-PG-WEB-015): <OrganizationProfileContent /> */}
    </Container>
  )
}
