import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Content" }

export default function ContentPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Content" description="Manage content." />
      {/* Future implementation (SL-PG-ADMIN-004): <ContentContent /> */}
    </Container>
  )
}
