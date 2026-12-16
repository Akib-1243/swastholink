import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Profession Directory" }

export default function ProfessionDirectoryPage() {
  return (
    <Container size="lg" className="space-y-6 py-8">
      <PageHeader
        title="Profession Directory"
        description="Discovery — Profession Directory."
      />
      {/* Future implementation (SL-PG-WEB-021): <ProfessionDirectoryContent /> */}
    </Container>
  )
}
