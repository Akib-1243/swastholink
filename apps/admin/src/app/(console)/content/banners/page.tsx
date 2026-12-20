import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { ContentBannersView } from "@/features/content-management"

export const metadata: Metadata = { title: "Banners" }

export default function ContentBannersPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Banners"}
        description={"Home and landing banners shown on the public site."}
      />
      <QueryProvider>
        <ContentBannersView />
      </QueryProvider>
    </Container>
  )
}
