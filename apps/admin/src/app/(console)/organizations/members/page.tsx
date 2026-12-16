import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Members" }

export default function OrganizationsMembersPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Members" description="Organizations — Members." />
      {/* Future implementation (SL-PG-ADMIN-058): <OrganizationsMembersContent /> */}
    </Container>
  )
}
