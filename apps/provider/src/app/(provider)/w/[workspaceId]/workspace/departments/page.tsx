import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Departments" }

export default function WorkspaceDepartmentsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Departments" description="Manage departments." />
      {/* Future implementation (SL-PG-PROVIDER-189): <WorkspaceDepartmentsContent /> */}
    </Container>
  )
}
