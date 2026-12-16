import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Home" }

export default function HomePage() {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageHeader title="Home" description="Marketing — Home." />
      {/* Future implementation (SL-PG-WEB-001): <HomeContent /> */}
    </Container>
  )
}
