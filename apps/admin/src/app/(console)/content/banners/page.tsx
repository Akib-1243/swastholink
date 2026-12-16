import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Banners" }

export default function ContentBannersPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Banners" description="Content — Banners." />
      {/* Future implementation (SL-PG-ADMIN-005): <ContentBannersContent /> */}
    </Container>
  )
}
