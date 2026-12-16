import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Session" }

export default function TelemedicineDetailSessionPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Session" description="Care — Session." />
      {/* Future implementation (SL-PG-PROVIDER-184): <TelemedicineDetailSessionContent /> */}
    </Container>
  )
}
