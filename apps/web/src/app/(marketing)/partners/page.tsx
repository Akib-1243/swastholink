import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Partners" }

export default function PartnersPage() {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageHeader title="Partners" description="Marketing — Partners." />
      {/* Future implementation (SL-PG-WEB-018): <PartnersContent /> */}
    </Container>
  )
}
