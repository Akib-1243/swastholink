import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Services" }

export default function ServicesPage() {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageHeader title="Services" description="Discovery — Services." />
      {/* Future implementation (SL-PG-WEB-024): <ServicesContent /> */}
    </Container>
  )
}
