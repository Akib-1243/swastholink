import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Contact" }

export default function ContactPage() {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageHeader title="Contact" description="Marketing — Contact." />
      {/* Future implementation (SL-PG-WEB-005): <ContactContent /> */}
    </Container>
  )
}
