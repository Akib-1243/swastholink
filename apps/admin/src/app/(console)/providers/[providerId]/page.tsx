import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { ProviderDetailView } from "@/features/providers"

export const metadata: Metadata = { title: "Providers detail" }

export default function ProvidersDetailPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Providers detail"}
        description={"One provider and its directory details."}
      />
      <QueryProvider>
        <ProviderDetailView />
      </QueryProvider>
    </Container>
  )
}
