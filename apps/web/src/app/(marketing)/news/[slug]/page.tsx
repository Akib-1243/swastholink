import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "News detail" }

export default function NewsDetailPage() {
  return (
    <Container size="lg" className="space-y-6 py-8">
      <PageHeader title="News detail" description="Marketing — News detail." />
      {/* Future implementation (SL-PG-WEB-012): <NewsDetailContent /> */}
    </Container>
  )
}
