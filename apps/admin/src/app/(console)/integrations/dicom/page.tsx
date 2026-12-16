import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Dicom" }

export default function IntegrationsDicomPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Dicom" description="Interoperability — Dicom." />
      {/* Future implementation (SL-PG-ADMIN-034): <IntegrationsDicomContent /> */}
    </Container>
  )
}
