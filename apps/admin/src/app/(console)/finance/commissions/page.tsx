import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Commissions" }

export default function FinanceCommissionsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Commissions" description="Finance — Commissions." />
      {/* Future implementation (SL-PG-ADMIN-011): <FinanceCommissionsContent /> */}
    </Container>
  )
}
