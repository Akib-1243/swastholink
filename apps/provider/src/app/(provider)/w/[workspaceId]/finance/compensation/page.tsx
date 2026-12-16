import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Compensation" }

export default function FinanceCompensationPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Compensation" description="Finance — Compensation." />
      {/* Future implementation (SL-PG-PROVIDER-077): <FinanceCompensationContent /> */}
    </Container>
  )
}
