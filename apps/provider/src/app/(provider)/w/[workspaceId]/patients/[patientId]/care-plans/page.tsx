import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Care Plans" }

export default function PatientsDetailCarePlansPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Care Plans" description="Care — Care Plans." />
      {/* Future implementation (SL-PG-PROVIDER-119): <PatientsDetailCarePlansContent /> */}
    </Container>
  )
}
