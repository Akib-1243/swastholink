import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { SupportTicketsView } from "@/features/support"

export const metadata: Metadata = { title: "Tickets" }

export default function SupportTicketsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Tickets"}
        description={"Support tickets and their status."}
      />
      <QueryProvider>
        <SupportTicketsView />
      </QueryProvider>
    </Container>
  )
}
