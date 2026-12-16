import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Help" }

export default function HelpPage() {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageHeader title="Help" description="Marketing — Help." />
      {/* Future implementation (SL-PG-WEB-008): <HelpContent /> */}
    </Container>
  )
}
