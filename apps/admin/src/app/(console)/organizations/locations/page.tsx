import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Locations" }

export default function OrganizationsLocationsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Locations" description="Organizations — Locations." />
      {/* Future implementation (SL-PG-ADMIN-057): <OrganizationsLocationsContent /> */}
    </Container>
  )
}
