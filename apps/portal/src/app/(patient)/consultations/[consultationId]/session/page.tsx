import { Container } from "@swastholink/ui/components/container"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Session" }

export default function ConsultationsDetailSessionPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Session"
        description="The live call for a scheduled consultation."
      />
      <EmptyState
        icon="video"
        title="No live session"
        description="A live session appears here once your clinician starts the consultation."
      />
    </Container>
  )
}
