import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Outpatient" }

export default function OutpatientPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Outpatient" description="Provider — Outpatient." />
      {/* Future implementation (SL-PG-PROVIDER-115): <OutpatientContent /> */}
    </Container>
  )
}
