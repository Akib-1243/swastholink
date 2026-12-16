import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Invitations" }

export default function InvitationsPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Invitations"
        description="Workspace Entry — Invitations."
      />
      {/* Future implementation (SL-PG-PROVIDER-002): <InvitationsContent /> */}
    </Container>
  )
}
