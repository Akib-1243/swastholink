import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "About" }

export default function AboutPage() {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageHeader title="About" description="Marketing — About." />
      {/* Future implementation (SL-PG-WEB-002): <AboutContent /> */}
    </Container>
  )
}
