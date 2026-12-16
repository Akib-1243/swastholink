import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Reports" }

export default function ReportsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Reports" description="Analytics — Reports." />
      {/* Future implementation (SL-PG-ADMIN-083): <ReportsContent /> */}
    </Container>
  )
}
