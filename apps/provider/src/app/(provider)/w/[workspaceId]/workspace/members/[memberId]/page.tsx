import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Members detail" }

export default function WorkspaceMembersDetailPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Members detail" description="Manage members detail." />
      {/* Future implementation (SL-PG-PROVIDER-194): <WorkspaceMembersDetailContent /> */}
    </Container>
  )
}
