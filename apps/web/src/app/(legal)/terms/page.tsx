import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Terms" }

export default function TermsPage() {
  return (
    <Container size="lg" className="space-y-6 py-8">
      <PageHeader title="Terms" description="Legal — Terms." />
      {/* Future implementation (SL-PG-WEB-028): <TermsContent /> */}
    </Container>
  )
}
