import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Data Access" }

export default function SecurityDataAccessPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Data Access" description="Security — Data Access." />
      {/* Future implementation (SL-PG-ADMIN-088): <SecurityDataAccessContent /> */}
    </Container>
  )
}
