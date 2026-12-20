import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { ContentEditorialView } from "@/features/content-management"

export const metadata: Metadata = { title: "Editorial" }

export default function ContentEditorialPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Editorial"}
        description={
          "Articles and editorial content awaiting or in publication."
        }
      />
      <QueryProvider>
        <ContentEditorialView />
      </QueryProvider>
    </Container>
  )
}
