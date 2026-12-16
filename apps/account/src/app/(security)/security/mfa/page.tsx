import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Mfa" }

export default function SecurityMfaPage() {
  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader title="Mfa" description="Security — Mfa." />
      {/* Future implementation (SL-PG-ACCOUNT-031): <SecurityMfaContent /> */}
    </Container>
  )
}
