import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { OperationsDiagnosticsView } from "@/features/operations"

export const metadata: Metadata = { title: "Diagnostics" }

export default function OperationsDiagnosticsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Diagnostics"}
        description={"Diagnostic orders across the platform."}
      />
      <QueryProvider>
        <OperationsDiagnosticsView />
      </QueryProvider>
    </Container>
  )
}
