import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Seo" }

export default function ContentSeoPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Seo" description="Content — Seo." />
      {/* Future implementation (SL-PG-ADMIN-008): <ContentSeoContent /> */}
    </Container>
  )
}
