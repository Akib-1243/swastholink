import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Procedures" }

export default function ClinicalProceduresPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Procedures" description="Care — Procedures." />
      {/* Future implementation (SL-PG-PROVIDER-056): <ClinicalProceduresContent /> */}
    </Container>
  )
}
