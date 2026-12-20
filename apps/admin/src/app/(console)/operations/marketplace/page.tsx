import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { OperationsMarketplaceView } from "@/features/operations"

export const metadata: Metadata = { title: "Marketplace" }

export default function OperationsMarketplacePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Marketplace"}
        description={"Orders placed on the service marketplace."}
      />
      <QueryProvider>
        <OperationsMarketplaceView />
      </QueryProvider>
    </Container>
  )
}
