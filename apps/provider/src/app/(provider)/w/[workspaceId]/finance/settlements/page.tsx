import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Settlements" }

export default function FinanceSettlementsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Settlements" description="Finance — Settlements." />
      {/* Future implementation (SL-PG-PROVIDER-085): <FinanceSettlementsContent /> */}
    </Container>
  )
}
