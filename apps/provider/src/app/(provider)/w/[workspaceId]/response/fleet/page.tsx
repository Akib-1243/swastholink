import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Fleet" }

export default function ResponseFleetPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Fleet" description="Response — Fleet." />
      {/* Future implementation (SL-PG-PROVIDER-154): <ResponseFleetContent /> */}
    </Container>
  )
}
