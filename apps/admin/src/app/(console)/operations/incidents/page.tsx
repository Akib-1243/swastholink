import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { OperationsIncidentsView } from "@/features/operations"

export const metadata: Metadata = { title: "Incidents" }

export default function OperationsIncidentsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Incidents"}
        description={"Medical response incidents under review."}
      />
      <QueryProvider>
        <OperationsIncidentsView />
      </QueryProvider>
    </Container>
  )
}
