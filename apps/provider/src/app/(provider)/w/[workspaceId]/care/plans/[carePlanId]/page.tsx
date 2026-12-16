import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Plans detail" }

export default function CarePlansDetailPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Plans detail" description="Care — Plans detail." />
      {/* Future implementation (SL-PG-PROVIDER-040): <CarePlansDetailContent /> */}
    </Container>
  )
}
