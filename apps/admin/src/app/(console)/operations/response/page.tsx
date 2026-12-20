import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { OperationsResponseView } from "@/features/operations"

export const metadata: Metadata = { title: "Response" }

export default function OperationsResponsePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Response"}
        description={"Active medical responses across the platform."}
      />
      <QueryProvider>
        <OperationsResponseView />
      </QueryProvider>
    </Container>
  )
}
