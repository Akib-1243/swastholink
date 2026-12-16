import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Recovery" }

export default function SecurityRecoveryPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Recovery" description="Security — Recovery." />
      {/* Future implementation (SL-PG-ACCOUNT-033): <SecurityRecoveryContent /> */}
    </Container>
  )
}
