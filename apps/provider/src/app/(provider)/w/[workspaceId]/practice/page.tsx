import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Practice" }

export default function PracticePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Practice" description="Professional — Practice." />
      {/* Future implementation (SL-PG-PROVIDER-137): <PracticeContent /> */}
    </Container>
  )
}
