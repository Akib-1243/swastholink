import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { ContentFeaturedProvidersView } from "@/features/content-management"

export const metadata: Metadata = { title: "Featured Providers" }

export default function ContentFeaturedProvidersPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Featured Providers"}
        description={"Providers highlighted across the public site."}
      />
      <QueryProvider>
        <ContentFeaturedProvidersView />
      </QueryProvider>
    </Container>
  )
}
