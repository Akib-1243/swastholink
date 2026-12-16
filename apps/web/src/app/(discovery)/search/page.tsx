import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Search" }

export default function SearchPage() {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageHeader title="Search" description="Discovery — Search." />
      {/* Future implementation (SL-PG-WEB-023): <SearchContent /> */}
    </Container>
  )
}
