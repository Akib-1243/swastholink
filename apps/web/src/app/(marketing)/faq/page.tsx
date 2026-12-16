import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "FAQ" }

export default function FaqPage() {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageHeader title="FAQ" description="Marketing — FAQ." />
      {/* Future implementation (SL-PG-WEB-007): <FaqContent /> */}
    </Container>
  )
}
