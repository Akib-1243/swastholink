import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Documents" }

export default function PatientsDetailDocumentsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Documents" description="Care — Documents." />
      {/* Future implementation (SL-PG-PROVIDER-121): <PatientsDetailDocumentsContent /> */}
    </Container>
  )
}
