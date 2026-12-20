import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { ProvidersRejectedView } from "@/features/providers"

export const metadata: Metadata = { title: "Rejected" }

export default function ProvidersRejectedPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Rejected"}
        description={"Providers whose verification was rejected."}
      />
      <QueryProvider>
        <ProvidersRejectedView />
      </QueryProvider>
    </Container>
  )
}
