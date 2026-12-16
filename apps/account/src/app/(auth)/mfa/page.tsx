import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Mfa" }

export default function MfaPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Mfa" description="Authentication — Mfa." />
      {/* Future implementation (SL-PG-ACCOUNT-009): <MfaContent /> */}
    </Container>
  )
}
