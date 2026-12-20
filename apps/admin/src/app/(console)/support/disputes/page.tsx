import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { SupportDisputesView } from "@/features/support"

export const metadata: Metadata = { title: "Disputes" }

export default function SupportDisputesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Disputes"}
        description={"Disputes registered for review."}
      />
      <QueryProvider>
        <SupportDisputesView />
      </QueryProvider>
    </Container>
  )
}
