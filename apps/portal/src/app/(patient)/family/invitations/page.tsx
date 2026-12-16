import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Invitations" }

export default function FamilyInvitationsPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Invitations" description="Family — Invitations." />
      {/* Future implementation (SL-PG-PORTAL-025): <FamilyInvitationsContent /> */}
    </Container>
  )
}
