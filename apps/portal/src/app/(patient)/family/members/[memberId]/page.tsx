import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Members detail" }

export default function FamilyMemberDetailPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Members detail"
        description="Family — Members detail."
      />
      {/* Future implementation (SL-PG-PORTAL-027): <FamilyMemberDetailContent /> */}
    </Container>
  )
}
