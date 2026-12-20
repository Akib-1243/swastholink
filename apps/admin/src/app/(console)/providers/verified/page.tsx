import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { ProvidersVerifiedView } from "@/features/providers"

export const metadata: Metadata = { title: "Verified" }

export default function ProvidersVerifiedPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Verified"}
        description={"Providers verified on the platform."}
      />
      <QueryProvider>
        <ProvidersVerifiedView />
      </QueryProvider>
    </Container>
  )
}
