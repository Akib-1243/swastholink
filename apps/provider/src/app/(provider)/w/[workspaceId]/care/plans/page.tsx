import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Plans" }

export default function CarePlansPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Plans" description="Care — Plans." />
      {/* Future implementation (SL-PG-PROVIDER-039): <CarePlansContent /> */}
    </Container>
  )
}
