import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Procedures" }

export default function HealthProceduresPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Procedures" description="Health — Procedures." />
      {/* Future implementation (SL-PG-PORTAL-055): <HealthProceduresContent /> */}
    </Container>
  )
}
