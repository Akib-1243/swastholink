import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Dashboard" }

export default function DashboardPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Dashboard" description="Manage dashboard." />
      {/* Future implementation (SL-PG-ADMIN-009): <DashboardContent /> */}
    </Container>
  )
}
