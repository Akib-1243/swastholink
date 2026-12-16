import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Participation" }

export default function UsersParticipationPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Participation"
        description="Identity — Participation."
      />
      {/* Future implementation (SL-PG-ADMIN-102): <UsersParticipationContent /> */}
    </Container>
  )
}
