import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { ContentPagesView } from "@/features/content-management"

export const metadata: Metadata = { title: "Pages" }

export default function ContentPagesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Pages"
        description="Help, FAQ, legal and partner pages on the public site."
      />
      <QueryProvider>
        <ContentPagesView />
      </QueryProvider>
    </Container>
  )
}
