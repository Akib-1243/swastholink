import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Featured Providers" }

export default function ContentFeaturedProvidersPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Featured Providers"
        description="Content — Featured Providers."
      />
      {/* Future implementation (SL-PG-ADMIN-007): <ContentFeaturedProvidersContent /> */}
    </Container>
  )
}
