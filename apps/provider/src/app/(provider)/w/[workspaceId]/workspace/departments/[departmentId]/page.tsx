import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Departments detail" }

export default function WorkspaceDepartmentsDetailPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Departments detail"
        description="Manage departments detail."
      />
      {/* Future implementation (SL-PG-PROVIDER-190): <WorkspaceDepartmentsDetailContent /> */}
    </Container>
  )
}
