import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { GovernanceDiagnosticsView } from "@/features/governance"

export const metadata: Metadata = { title: "Diagnostics" }

export default function GovernanceDiagnosticsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Diagnostics"}
        description={"The diagnostic test catalogue."}
      />
      <QueryProvider>
        <GovernanceDiagnosticsView />
      </QueryProvider>
    </Container>
  )
}
