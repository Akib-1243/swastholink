import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "How It Works" }

export default function HowItWorksPage() {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageHeader
        title="How It Works"
        description="Marketing — How It Works."
      />
      {/* Future implementation (SL-PG-WEB-010): <HowItWorksContent /> */}
    </Container>
  )
}
