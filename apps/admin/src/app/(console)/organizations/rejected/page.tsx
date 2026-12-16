import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Rejected" }

export default function OrganizationsRejectedPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Rejected" description="Organizations — Rejected." />
      {/* Future implementation (SL-PG-ADMIN-060): <OrganizationsRejectedContent /> */}
    </Container>
  )
}
