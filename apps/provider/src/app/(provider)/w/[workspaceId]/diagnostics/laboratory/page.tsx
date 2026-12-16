import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Laboratory" }

export default function DiagnosticsLaboratoryPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Laboratory" description="Provider — Laboratory." />
      {/* Future implementation (SL-PG-PROVIDER-062): <DiagnosticsLaboratoryContent /> */}
    </Container>
  )
}
