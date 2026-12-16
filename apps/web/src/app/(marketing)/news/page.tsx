import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "News" }

export default function NewsPage() {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageHeader title="News" description="Marketing — News." />
      {/* Future implementation (SL-PG-WEB-011): <NewsContent /> */}
    </Container>
  )
}
