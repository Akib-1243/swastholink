import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Nursing" }

export default function NursingPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Nursing" description="Provider — Nursing." />
      {/* Future implementation (SL-PG-PROVIDER-110): <NursingContent /> */}
    </Container>
  )
}
