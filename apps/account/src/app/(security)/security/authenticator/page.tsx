import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Authenticator" }

export default function SecurityAuthenticatorPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Authenticator"
        description="Security — Authenticator."
      />
      {/* Future implementation (SL-PG-ACCOUNT-028): <SecurityAuthenticatorContent /> */}
    </Container>
  )
}
