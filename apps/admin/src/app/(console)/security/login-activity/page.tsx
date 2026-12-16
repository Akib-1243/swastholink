import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Login Activity" }

export default function SecurityLoginActivityPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Login Activity"
        description="Security — Login Activity."
      />
      {/* Future implementation (SL-PG-ADMIN-089): <SecurityLoginActivityContent /> */}
    </Container>
  )
}
