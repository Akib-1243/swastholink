import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Admissions" }

export default function AdmissionsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Admissions" description="Provider — Admissions." />
      {/* Future implementation (SL-PG-PROVIDER-009): <AdmissionsContent /> */}
    </Container>
  )
}
