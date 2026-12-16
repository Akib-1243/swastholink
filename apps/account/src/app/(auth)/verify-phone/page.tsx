import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Verify Phone" }

export default function VerifyPhonePage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Verify Phone"
        description="Authentication — Verify Phone."
      />
      {/* Future implementation (SL-PG-ACCOUNT-038): <VerifyPhoneContent /> */}
    </Container>
  )
}
