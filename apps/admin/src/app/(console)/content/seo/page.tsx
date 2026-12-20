import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { ContentSeoView } from "@/features/content-management"

export const metadata: Metadata = { title: "SEO" }

export default function ContentSeoPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"SEO"}
        description={"Search metadata for the public pages."}
      />
      <QueryProvider>
        <ContentSeoView />
      </QueryProvider>
    </Container>
  )
}
