import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { SupportTicketDetailView } from "@/features/support"

export const metadata: Metadata = { title: "Tickets detail" }

export default function SupportTicketsDetailPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Tickets detail"}
        description={"One support ticket and its details."}
      />
      <QueryProvider>
        <SupportTicketDetailView />
      </QueryProvider>
    </Container>
  )
}
