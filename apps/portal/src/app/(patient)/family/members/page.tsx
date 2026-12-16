import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Members" }

export default function FamilyMembersPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Members" description="Family — Members." />
      {/* Future implementation (SL-PG-PORTAL-026): <FamilyMembersContent /> */}
    </Container>
  )
}
