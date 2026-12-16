import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Discharge" }

export default function DischargePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Discharge" description="Provider — Discharge." />
      {/* Future implementation (SL-PG-PROVIDER-070): <DischargeContent /> */}
    </Container>
  )
}
