import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { ProvidersPendingView } from "@/features/providers"

export const metadata: Metadata = { title: "Pending" }

export default function ProvidersPendingPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Pending"}
        description={"Providers waiting for verification."}
      />
      <QueryProvider>
        <ProvidersPendingView />
      </QueryProvider>
    </Container>
  )
}
