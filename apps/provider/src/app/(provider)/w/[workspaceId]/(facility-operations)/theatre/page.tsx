import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Theatre" }

export default function TheatrePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Theatre" description="Provider — Theatre." />
      {/* Future implementation (SL-PG-PROVIDER-185): <TheatreContent /> */}
    </Container>
  )
}
