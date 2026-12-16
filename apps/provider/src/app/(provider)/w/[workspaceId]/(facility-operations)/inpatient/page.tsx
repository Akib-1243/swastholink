import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Inpatient" }

export default function InpatientPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Inpatient" description="Provider — Inpatient." />
      {/* Future implementation (SL-PG-PROVIDER-088): <InpatientContent /> */}
    </Container>
  )
}
