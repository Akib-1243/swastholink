import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { UsersParticipationView } from "@/features/users"

export const metadata: Metadata = { title: "Participation" }

export default function UsersParticipationPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Participation"}
        description={"How accounts take part across the platform."}
      />
      <QueryProvider>
        <UsersParticipationView />
      </QueryProvider>
    </Container>
  )
}
