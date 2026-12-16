import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Safety" }

export default function SafetyPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Safety" description="Provider — Safety." />
      {/* Future implementation (SL-PG-PROVIDER-165): <SafetyContent /> */}
    </Container>
  )
}
