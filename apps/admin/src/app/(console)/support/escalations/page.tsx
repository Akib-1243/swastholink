import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { SupportEscalationsView } from "@/features/support"

export const metadata: Metadata = { title: "Escalations" }

export default function SupportEscalationsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Escalations"}
        description={"Care escalations raised to support."}
      />
      <QueryProvider>
        <SupportEscalationsView />
      </QueryProvider>
    </Container>
  )
}
