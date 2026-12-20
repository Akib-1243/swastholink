import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { OperationsCareView } from "@/features/operations"

export const metadata: Metadata = { title: "Care" }

export default function OperationsCarePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Care"}
        description={"Care episodes across the platform."}
      />
      <QueryProvider>
        <OperationsCareView />
      </QueryProvider>
    </Container>
  )
}
